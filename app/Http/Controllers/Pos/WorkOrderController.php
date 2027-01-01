<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWorkOrderPartRequest;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\WorkOrder;
use App\Models\WorkOrderService;
use App\Models\WorkOrderPart;
use App\Models\WorkOrderEstimate;
use App\Models\WorkOrderPayment;
use App\Models\Vehicle;
use App\Models\Mechanic;
use App\Models\Service;
use App\Models\Product;

class WorkOrderController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = WorkOrder::with(['vehicle.customer', 'mechanic'])->latest();

        if ($user->role === 'mekanik') {
            $query->whereHas('mechanic', fn ($q) => $q->where('user_id', $user->id));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_masuk', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $workOrders = $query->get();
        return view('backend.work_order.work_order_all', compact('workOrders'));
    }

    public function create()
    {
        $vehicles = Vehicle::with('customer')->where('status', 'aktif')->get();
        $mechanics = Mechanic::where('status', 'aktif')->get();
        return view('backend.work_order.work_order_add', compact('vehicles', 'mechanics'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'keluhan'    => 'required|string',
            'kilometer'  => 'nullable|integer|min:0',
        ]);

        return DB::transaction(function () use ($request) {
            $year = now()->year;
            $last = WorkOrder::whereYear('created_at', $year)->lockForUpdate()->count();
            $nomorWo = sprintf('WO-%d-%04d', $year, $last + 1);

            $workOrder = WorkOrder::create([
                'nomor_wo'        => $nomorWo,
                'vehicle_id'      => $request->vehicle_id,
                'mechanic_id'     => $request->mechanic_id,
                'tanggal_masuk'   => now(),
                'kilometer'       => $request->kilometer,
                'keluhan'         => $request->keluhan,
                'status'          => WorkOrder::STATUS_WAITING,
                'total_jasa'      => 0,
                'total_sparepart' => 0,
                'total_biaya'     => 0,
                'created_by'      => Auth::id(),
            ]);

            return redirect()->route('work-order.show', $workOrder->id)->with([
                'message'    => "Work Order {$nomorWo} berhasil dibuat.",
                'alert-type' => 'success'
            ]);
        });
    }

    public function show($id)
    {
        $workOrder = WorkOrder::with([
            'vehicle.customer',
            'mechanic',
            'services.service',
            'parts.product',
            'estimates',
            'payment'
        ])->findOrFail($id);

        $mechanics = Mechanic::where('status', 'aktif')->get();
        $services  = Service::where('status', 'aktif')->get();
        $products  = Product::where('quantity', '>', 0)->get();

        return view('backend.work_order.work_order_detail', compact('workOrder', 'mechanics', 'services', 'products'));
    }

    public function addService(Request $request, $id)
    {
        $workOrder = WorkOrder::findOrFail($id);
        if (! $workOrder->isEditable()) {
            return back()->with(['message' => 'BR-12: WO sudah terkunci dan tidak dapat diubah.', 'alert-type' => 'error']);
        }

        $request->validate([
            'service_id' => 'required|exists:services,id',
            'jumlah'     => 'required|integer|min:1',
        ]);

        $service = Service::findOrFail($request->service_id);

        WorkOrderService::create([
            'work_order_id' => $workOrder->id,
            'service_id'    => $service->id,
            'jumlah'        => $request->jumlah,
            'harga'         => $service->tarif,
            'subtotal'      => $service->tarif * $request->jumlah,
            'created_by'    => Auth::id(),
        ]);

        $workOrder->recalculateTotal();

        return back()->with(['message' => 'Jasa berhasil ditambahkan.', 'alert-type' => 'success']);
    }

    public function removeService($serviceDetailId)
    {
        $item = WorkOrderService::with('workOrder')->findOrFail($serviceDetailId);
        if (! $item->workOrder->isEditable()) {
            return back()->with(['message' => 'BR-12: WO sudah terkunci dan tidak dapat diubah.', 'alert-type' => 'error']);
        }

        $workOrder = $item->workOrder;
        $item->delete();
        $workOrder->recalculateTotal();

        return back()->with(['message' => 'Item jasa dihapus.', 'alert-type' => 'success']);
    }

    public function addPart(StoreWorkOrderPartRequest $request, $id)
    {
        $workOrder = WorkOrder::findOrFail($id);
        if (! $workOrder->isEditable()) {
            return back()->with(['message' => 'BR-12: WO sudah terkunci dan tidak dapat diubah.', 'alert-type' => 'error']);
        }

        $product = Product::findOrFail($request->product_id);

        WorkOrderPart::create([
            'work_order_id' => $workOrder->id,
            'product_id'    => $product->id,
            'jumlah'        => $request->jumlah,
            'harga'         => $product->harga_jual,
            'subtotal'      => $product->harga_jual * $request->jumlah,
            'terpakai'      => false,
            'created_by'    => Auth::id(),
        ]);

        $workOrder->recalculateTotal();

        return back()->with(['message' => 'Sparepart ditambahkan ke daftar.', 'alert-type' => 'success']);
    }

    public function approveEstimate(Request $request, $id)
    {
        $workOrder = WorkOrder::with(['services.service', 'parts.product'])->findOrFail($id);
        if (! $workOrder->isEditable()) {
            return back()->with(['message' => 'BR-12: WO sudah terkunci.', 'alert-type' => 'error']);
        }

        $latestVersion = $workOrder->estimates()->max('versi') ?? 0;

        $rincian = [
            'jasa' => $workOrder->services->map(fn($s) => [
                'nama'     => $s->service->nama_jasa ?? '-',
                'jumlah'   => $s->jumlah,
                'harga'    => $s->harga,
                'subtotal' => $s->subtotal,
            ]),
            'sparepart' => $workOrder->parts->map(fn($p) => [
                'nama'     => $p->product->name ?? '-',
                'jumlah'   => $p->jumlah,
                'harga'    => $p->harga,
                'subtotal' => $p->subtotal,
            ]),
        ];

        WorkOrderEstimate::create([
            'work_order_id'  => $workOrder->id,
            'versi'          => $latestVersion + 1,
            'rincian'        => $rincian,
            'total_estimasi' => $workOrder->total_biaya,
            'status'         => 'disetujui',
            'disetujui_at'   => now(),
            'created_by'     => Auth::id(),
        ]);

        return back()->with(['message' => 'Estimasi disetujui pelanggan.', 'alert-type' => 'success']);
    }

    public function markPartUsed($partId, StockService $stockService)
    {
        return DB::transaction(function () use ($partId, $stockService) {
            $part = WorkOrderPart::with(['workOrder', 'product'])->lockForUpdate()->findOrFail($partId);

            if (! $part->workOrder->isEditable()) {
                return back()->with(['message' => 'BR-12: WO sudah terkunci.', 'alert-type' => 'error']);
            }

            if ($part->terpakai) {
                return back()->with(['message' => 'BR-07: Sparepart sudah ditandai terpakai sebelumnya.', 'alert-type' => 'error']);
            }

            if ($part->product->quantity < $part->jumlah) {
                return back()->with(['message' => 'BR-06: Stok fisik gudang tidak mencukupi.', 'alert-type' => 'error']);
            }

            $stockService->change(
                $part->product,
                -$part->jumlah,
                'keluar',
                $part,
                Auth::id(),
                "Dipakai pada {$part->workOrder->nomor_wo}"
            );

            $part->update([
                'terpakai'    => true,
                'terpakai_at' => now(),
                'updated_by'  => Auth::id(),
            ]);

            return back()->with(['message' => 'Sparepart ditandai terpakai & stok dicatat.', 'alert-type' => 'success']);
        });
    }

    public function removePart($partId, StockService $stockService)
    {
        return DB::transaction(function () use ($partId, $stockService) {
            $part = WorkOrderPart::with(['workOrder', 'product'])->lockForUpdate()->findOrFail($partId);

            if (! $part->workOrder->isEditable()) {
                return back()->with(['message' => 'BR-12: WO sudah terkunci.', 'alert-type' => 'error']);
            }

            if ($part->terpakai) {
                $stockService->change(
                    $part->product,
                    +$part->jumlah,
                    'batal_pakai',
                    $part,
                    Auth::id(),
                    "Pembatalan item pada {$part->workOrder->nomor_wo}"
                );
            }

            $workOrder = $part->workOrder;
            $part->delete();
            $workOrder->recalculateTotal();

            return back()->with(['message' => 'Sparepart dihapus dan stok disesuaikan.', 'alert-type' => 'success']);
        });
    }

    public function updateStatus(Request $request, $id)
    {
        $workOrder = WorkOrder::with('parts')->findOrFail($id);
        $newStatus = $request->status;

        if (! $workOrder->isEditable()) {
            return back()->with(['message' => 'BR-12: WO sudah terkunci.', 'alert-type' => 'error']);
        }

        if ($workOrder->status === WorkOrder::STATUS_WAITING && $newStatus === WorkOrder::STATUS_CANCELLED) {
            if ($workOrder->parts()->where('terpakai', true)->exists()) {
                return back()->with(['message' => 'Ditolak: Sudah ada sparepart yang terpakai.', 'alert-type' => 'error']);
            }
            $workOrder->update(['status' => WorkOrder::STATUS_CANCELLED, 'updated_by' => Auth::id()]);
            return back()->with(['message' => 'Work Order dibatalkan.', 'alert-type' => 'success']);
        }

        if ($workOrder->status === WorkOrder::STATUS_WAITING && $newStatus === WorkOrder::STATUS_IN_PROGRESS) {
            if (! $workOrder->hasApprovedEstimate()) {
                return back()->with(['message' => 'BR-04: Estimasi belum disetujui pelanggan.', 'alert-type' => 'error']);
            }
            $mechanicId = $request->mechanic_id ?? $workOrder->mechanic_id;
            if (! $mechanicId) {
                return back()->with(['message' => 'Mekanik wajib ditunjuk sebelum dikerjakan.', 'alert-type' => 'error']);
            }

            $workOrder->update([
                'mechanic_id' => $mechanicId,
                'status'      => WorkOrder::STATUS_IN_PROGRESS,
                'updated_by'  => Auth::id(),
            ]);
            return back()->with(['message' => 'Pengerjaan dimulai (status: dikerjakan).', 'alert-type' => 'success']);
        }

        if ($workOrder->status === WorkOrder::STATUS_IN_PROGRESS && $newStatus === WorkOrder::STATUS_COMPLETED) {
            if ($workOrder->parts()->where('terpakai', false)->exists()) {
                return back()->with(['message' => 'Semua sparepart wajib ditandai terpakai atau dihapus sebelum selesai.', 'alert-type' => 'error']);
            }

            $workOrder->update([
                'status'          => WorkOrder::STATUS_COMPLETED,
                'tanggal_selesai' => now(),
                'updated_by'      => Auth::id(),
            ]);
            return back()->with(['message' => 'Pekerjaan selesai (status: selesai).', 'alert-type' => 'success']);
        }

        return back()->with(['message' => 'BR-03: Perpindahan status tidak berurutan / tidak valid.', 'alert-type' => 'error']);
    }

    public function processPayment(Request $request, $id)
    {
        return DB::transaction(function () use ($request, $id) {
            $workOrder = WorkOrder::lockForUpdate()->findOrFail($id);

            if ($workOrder->status !== WorkOrder::STATUS_COMPLETED) {
                return back()->with(['message' => 'BR-03: Pembayaran hanya untuk WO berstatus selesai.', 'alert-type' => 'error']);
            }

            $request->validate([
                'metode'       => 'required|in:tunai,transfer,qris',
                'jumlah_bayar' => 'required|numeric|min:0',
            ]);

            if ($request->jumlah_bayar < $workOrder->total_biaya) {
                return back()->with(['message' => 'BR-11: Jumlah bayar kurang dari total tagihan.', 'alert-type' => 'error']);
            }

            WorkOrderPayment::create([
                'work_order_id' => $workOrder->id,
                'tanggal_bayar' => now(),
                'metode'        => $request->metode,
                'total_tagihan' => $workOrder->total_biaya,
                'jumlah_bayar'  => $request->jumlah_bayar,
                'kembalian'     => $request->jumlah_bayar - $workOrder->total_biaya,
                'created_by'    => Auth::id(),
            ]);

            $workOrder->update([
                'status'     => WorkOrder::STATUS_PAID,
                'updated_by' => Auth::id(),
            ]);

            return back()->with(['message' => 'Pembayaran berhasil! WO terkunci (dibayar).', 'alert-type' => 'success']);
        });
    }
}

 

<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class CustomerController extends Controller
{
    public function CustomerAll()
    {
        $customers = Customer::latest()->get();

        return view('backend.customer.customer_all', compact('customers'));
    }

    public function CustomerAdd()
    {
        return view('backend.customer.customer_add');
    }

    public function CustomerStore(Request $request)
    {
        $data = $request->validate($this->validationRules());
        $image = $request->file('customer_image');
        unset($data['customer_image']);

        if ($image) {
            $data['customer_image'] = $this->storeImage($image);
        }

        $data['created_by'] = Auth::id();
        Customer::create($data);

        return redirect()->route('customer.all')->with([
            'message' => 'Customer berhasil ditambahkan.',
            'alert-type' => 'success',
        ]);
    }

    public function CustomerEdit($id)
    {
        $customer = Customer::findOrFail($id);

        return view('backend.customer.customer_edit', compact('customer'));
    }

    public function CustomerUpdate(Request $request)
    {
        $data = $request->validate($this->validationRules());
        $customer = Customer::findOrFail($request->input('id'));
        $image = $request->file('customer_image');
        unset($data['customer_image']);

        if ($image) {
            $oldImage = $customer->customer_image;
            $data['customer_image'] = $this->storeImage($image);
        }

        $data['updated_by'] = Auth::id();
        $customer->update($data);

        if ($image && $oldImage) {
            $this->deleteImage($oldImage);
        }

        return redirect()->route('customer.all')->with([
            'message' => 'Customer berhasil diperbarui.',
            'alert-type' => 'success',
        ]);
    }

    public function CustomerDelete($id)
    {
        $customer = Customer::findOrFail($id);
        $image = $customer->customer_image;
        $customer->delete();

        if ($image) {
            $this->deleteImage($image);
        }

        return redirect()->route('customer.all')->with([
            'message' => 'Customer berhasil dihapus.',
            'alert-type' => 'success',
        ]);
    }

    private function validationRules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:255'],
            'customer_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'mobile_no' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:0,1'],
        ];
    }

    private function storeImage($image): string
    {
        $directory = public_path('upload/customer_images');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = Str::uuid().'.'.$image->extension();

        Image::make($image->getRealPath())
            ->resize(300, 300, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })
            ->save($directory.DIRECTORY_SEPARATOR.$filename, 85);

        return $filename;
    }

    private function deleteImage(string $filename): void
    {
        $path = public_path('upload/customer_images/'.basename($filename));

        if (is_file($path)) {
            unlink($path);
        }
    }
}
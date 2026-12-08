<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Services\ItemImageService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Session;

class ItemController extends Controller
{
    public function __construct(private ItemImageService $images)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::orderBy('title')->get();

        return view('items.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('items.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'max:50'],
            'description' => ['required'],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'sku' => ['required', 'max:12', 'unique:items,sku'],
            'picture' => ['required', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
        ]);

        // Saves the original (name + timestamp) plus tn_ (100x100) and lrg_ (300x300)
        $picture_path = $this->images->store($request->file('picture'));

        try {
            $item = new \App\Models\Item;
            $item->category_id = $request->category_id;
            $item->title = $request->title;
            $item->description = $request->description;
            $item->price = $request->price;
            $item->quantity = $request->quantity;
            $item->sku = $request->sku;
            $item->picture = $picture_path;
            $item->save();
        } catch (\Throwable $e) {
            $this->images->delete($picture_path);

            throw $e;
        }

        Session::flash('success', 'A new item has been created');

        return redirect()
            ->route('items.index')
            ->with('success', 'A new item has been created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        return view('items.edit')->with('item', $item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'max:50'],
            'description' => ['required'],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'sku' => ['required', 'max:12',
                Rule::unique('items', 'sku')->ignore($item->id)],
            'picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
        ]);

        $oldPicture = $item->picture;
        $newPicture = null;

        // Replacing the picture is optional
        if ($request->hasFile('picture')) {
            $newPicture = $this->images->store($request->file('picture'));
        }

        try {
            $item->category_id = $validated['category_id'];
            $item->title = $validated['title'];
            $item->description = $validated['description'];
            $item->price = $validated['price'];
            $item->quantity = $validated['quantity'];
            $item->sku = $validated['sku'];

            if ($newPicture) {
                $item->picture = $newPicture;
            }

            $item->save();
        } catch (\Throwable $e) {
            $this->images->delete($newPicture);

            throw $e;
        }

        // New images are saved; remove the original 3 files
        if ($newPicture) {
            $this->images->delete($oldPicture);
        }

        return redirect()
            ->route('items.index')
            ->with('success', 'The product has been updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        // The Item model deletes the 3 image files only when the record is
        // permanently removed (not on a soft delete).
        $item->delete();

        return redirect()
            ->route('items.index')
            ->with('success', 'Product deleted');
    }
}

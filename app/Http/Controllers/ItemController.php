<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use Illuminate\Support\Facades\Storage;
use DataTables;

class ItemController extends Controller
{
    // Return JSON for DataTables
    public function getItems(Request $request)
    {
        $data = Item::latest()->get();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('role', function($row){
                return $row->role ? implode(',', json_decode($row->role)) : '';
            })
            ->addColumn('profile_image', function($row){
                return $row->profile_image ? '<img src="/storage/images/'.$row->profile_image.'" width="50"/>' : '';
            })
            ->addColumn('action', function($row){
                return '
                    <a href="javascript:void(0)" data-id="'.$row->id.'" class="edit btn btn-primary btn-sm">Edit</a>
                    <a href="javascript:void(0)" data-id="'.$row->id.'" class="delete btn btn-danger btn-sm">Delete</a>
                ';
            })
            ->rawColumns(['profile_image', 'action'])
            ->make(true);
    }

    // Store or update
    public function store(Request $request)
{
    $request->validate([
        'name'=>'required|string|max:255',
        'email'=>'required|email',
        'phone'=>'required',
        'gender'=>'required',
        'status'=>'required',
        'role'=>'required|array',
        'profile_image'=>'nullable|image|mimes:jpg,png,jpeg,gif,svg|max:2048'
    ]);

    $imageName = $request->hidden_image;

    if($request->hasFile('profile_image')){
        $imageName = time().'_'.$request->profile_image->getClientOriginalName();
        $request->profile_image->storeAs('public/images', $imageName);
    }

    if($request->item_id){
    $item = Item::find($request->item_id);
    $item->update([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'gender' => $request->gender,
        'status' => $request->status,
        'role' => json_encode($request->role),
        'profile_image' => $imageName ?? $request->hidden_image
    ]);
} else {
    Item::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'gender' => $request->gender,
        'status' => $request->status,
        'role' => json_encode($request->role),
        'profile_image' => $imageName ?? null
    ]);
}


    return response()->json(['success'=>'Item saved successfully.']);
}



    // Edit item
    public function edit($id)
    {
        $item = Item::find($id);
        $item->role = json_decode($item->role);
        return response()->json($item);
    }

    // Delete item
    public function destroy($id)
    {
        $item = Item::find($id);
        if($item->profile_image){
            Storage::delete('public/images/'.$item->profile_image);
        }
        $item->delete();
        return response()->json(['success'=>'Item deleted successfully.']);
    }
}

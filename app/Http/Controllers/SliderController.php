<?php

namespace App\Http\Controllers;

use App\Category;
use App\Product;
use App\Slider;
use Illuminate\Http\Request;
use Image;


class SliderController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:sliders.manage']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $sliders = Slider::with(['childcategory','category','subcategory','products'])->get();
        return view("admin.slider.index", compact("sliders"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create()
    {

        $product = Product::all();
        $category = Category::all();
        return view("admin.slider.create", compact("product", "category"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
{
    $request->validate([
        'image' => 'required|mimes:png,jpeg,jpg,gif,bmp|max:2048', // 2MB
    ]);

    $slider = new Slider;

    // ---------------- LINK BY LOGIC ----------------
    if ($request->link_by == 'cat') {
        $slider->category_id = $request->category_id;
    } elseif ($request->link_by == 'sub') {
        $slider->child = $request->subcat;
    } elseif ($request->link_by == 'url') {
        $slider->url = $request->url;
    } elseif ($request->link_by == 'child') {
        $slider->grand_id = $request->child;
    } elseif ($request->link_by == 'pro') {
        $slider->product_id = $request->pro;
    }

    // ---------------- BASIC FIELDS ----------------
    $slider->link_by = $request->link_by;
    $slider->topheading = $request->heading;
    $slider->heading = $request->subheading;
    $slider->headingtextcolor = $request->headingtextcolor;
    $slider->subheadingcolor = $request->subheadingcolor;
    $slider->buttonname = $request->buttonname;
    $slider->moredesc = $request->moredesc;
    $slider->moredesccolor = $request->moredesccolor;
    $slider->btnbgcolor = $request->btnbgcolor;
    $slider->btntextcolor = $request->btntextcolor;
    $slider->short_description = $request->short_description;
    $slider->short_description_color = $request->short_description_color;

    // ---------------- CALL SUPPORT ----------------
    $slider->call_support_status = $request->call_support_status == 'on' ? '1' : '0';
    $slider->call_title = $request->call_title;
    $slider->call_title_color = $request->call_title_color;
    $slider->call_no = $request->call_no;
    $slider->call_no_color = $request->call_no_color;
    $slider->call_icon_color = $request->call_icon_color;

    // ---------------- STATUS ----------------
    $slider->status = $request->has('status') ? '1' : '0';

    // ---------------- IMAGE HANDLING ----------------
    if ($request->hasFile('image')) {

        $file = $request->file('image');
        $path = public_path('/images/slider/');

        if (!file_exists($path)) {
            mkdir($path, 0755, true);
        }

        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());

        $image = Image::make($file->getRealPath());

        // Resize ONLY if image is larger, keep quality, NO crop
        // $image->resize(1247, 520, function ($constraint) {
        //     $constraint->aspectRatio();
        //     $constraint->upsize(); // prevent blur
        // });

        // Save with high quality (JPEG/WebP quality)
        $image->save($path . $filename, 92);

        $slider->image = $filename;
    }

    // ---------------- SAVE ----------------
    $slider->save();

    return redirect()
        ->route('slider.index')
        ->with('added', __('Slider has been created!'));
}

    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $category = Category::all();
        $slider = Slider::findOrFail($id);
        $product = Product::all();
        return view("admin.slider.edit", compact("slider", "product", "category"));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
{
    $slider = Slider::findOrFail($id);

    $request->validate([
        'image' => 'nullable|mimes:png,jpeg,jpg,gif,bmp|max:2048',
    ]);

    // ---------------- LINK BY LOGIC ----------------
    $slider->category_id = null;
    $slider->child = null;
    $slider->url = null;
    $slider->grand_id = null;
    $slider->product_id = null;

    if ($request->link_by == 'cat') {
        $slider->category_id = $request->category_id;
    } elseif ($request->link_by == 'sub') {
        $slider->child = $request->subcat;
    } elseif ($request->link_by == 'url') {
        $slider->url = $request->url;
    } elseif ($request->link_by == 'child') {
        $slider->grand_id = $request->child;
    } elseif ($request->link_by == 'pro') {
        $slider->product_id = $request->pro;
    }

    // ---------------- BASIC FIELDS ----------------
    $slider->link_by = $request->link_by;
    $slider->topheading = $request->heading;
    $slider->heading = $request->subheading;
    $slider->headingtextcolor = $request->headingtextcolor;
    $slider->subheadingcolor = $request->subheadingcolor;
    $slider->buttonname = $request->buttonname;
    $slider->moredesc = $request->moredesc;
    $slider->moredesccolor = $request->moredesccolor;
    $slider->btnbgcolor = $request->btnbgcolor;
    $slider->btntextcolor = $request->btntextcolor;
    $slider->short_description = $request->short_description;
    $slider->short_description_color = $request->short_description_color;

    // ---------------- STATUS ----------------
    $slider->status = $request->has('status') ? '1' : '0';

    // ---------------- CALL SUPPORT ----------------
    $slider->call_support_status = $request->call_support_status == 'on' ? '1' : '0';
    $slider->call_title = $request->call_title;
    $slider->call_title_color = $request->call_title_color;
    $slider->call_no = $request->call_no;
    $slider->call_no_color = $request->call_no_color;
    $slider->call_icon_color = $request->call_icon_color;

    // ---------------- IMAGE UPDATE ----------------
    if ($request->hasFile('image')) {

        $path = public_path('/images/slider/');

        if (!file_exists($path)) {
            mkdir($path, 0755, true);
        }

        // Delete old image safely
        if (!empty($slider->image) && file_exists($path . $slider->image)) {
            unlink($path . $slider->image);
        }

        $file = $request->file('image');
        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());

        $image = Image::make($file->getRealPath());

        // Resize only if needed, NO crop, NO upscale
        // $image->resize(1247, 520, function ($constraint) {
        //     $constraint->aspectRatio();
        //     $constraint->upsize();
        // });

        // High-quality save
        $image->save($path . $filename, 92);

        $slider->image = $filename;
    }

    // ---------------- SAVE ----------------
    $slider->save();

    return redirect()
        ->route('slider.index')
        ->with('added', __('Slider has been updated!'));
}

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $cat = Slider::find($id);
        $value = $cat->delete();
        if ($value) {
            session()->flash("deleted", __("Slider has been deleted"));
            return redirect("admin/slider");
        }
    }

}
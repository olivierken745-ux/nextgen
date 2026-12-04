<?php
namespace App\Http\Controllers;

use App\Country;
use DataTables;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index(Request $request)
    {

        $data = Country::join('allcountry', 'allcountry.iso3', '=', 'countries.country')->select('countries.id as cid', 'allcountry.*');

        $countries = Country::all();

        if ($request->ajax()) {

            return Datatables::of($data)->addIndexColumn()
                ->addColumn('action', 'admin.country.actionbtn')
                ->rawColumns(['action'])
                ->make(true);
        }

        return view("admin.country.index", compact('countries'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view("admin.country.add_country");
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $iso3 = $this->resolveCountryIso3($request->country);

        if (!$iso3) {
            return back()->with('warning', __('No country found with this CODE !').' '.__('Use ISO3 e.g. ARE for UAE, IND for India.'))->withInput();
        }

        $request->merge(['country' => $iso3]);

        $this->validate($request, [
            "country" => "required|unique:countries,country|min:3|max:3",
        ], [
            "country.required" => __("Country name is required"),
            "country.min" => __("Country code (ISO3) have 3 digit only"),
            "country.max" => __('Country code (ISO3) have 3 digit only '),
            "country.unique" => __("This country is already added !"),
        ]);

        $obj = new Country;
        $obj->country = $iso3;
        $value = $obj->save();

        if ($value) {
            session()->flash("added", __("Country has been added !"));
            return back();
        }
    }

    /**
     * Accept ISO3 (ARE), ISO2 (AE), or common names (UAE / United Arab Emirates).
     */
    protected function resolveCountryIso3($input)
    {
        $raw = strtoupper(trim((string) $input));
        if ($raw === '') {
            return null;
        }

        $aliases = [
            'UAE' => 'ARE',
            'U.A.E' => 'ARE',
            'U.A.E.' => 'ARE',
            'UNITED ARAB EMIRATES' => 'ARE',
            'EMIRATES' => 'ARE',
            'INDIA' => 'IND',
            'USA' => 'USA',
            'UNITED STATES' => 'USA',
            'UNITED STATES OF AMERICA' => 'USA',
            'UK' => 'GBR',
            'UNITED KINGDOM' => 'GBR',
            'GREAT BRITAIN' => 'GBR',
            'KSA' => 'SAU',
            'SAUDI' => 'SAU',
            'SAUDI ARABIA' => 'SAU',
        ];

        if (isset($aliases[$raw])) {
            $raw = $aliases[$raw];
        }

        $country = \DB::table('allcountry')->where('iso3', $raw)->first();
        if ($country) {
            return $country->iso3;
        }

        $country = \DB::table('allcountry')->where('iso', $raw)->first();
        if ($country) {
            return $country->iso3;
        }

        $country = \DB::table('allcountry')
            ->whereRaw('UPPER(nicename) = ?', [$raw])
            ->orWhereRaw('UPPER(name) = ?', [$raw])
            ->first();

        return $country ? $country->iso3 : null;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Country  $country
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $country = Country::findOrFail($id);
        return view("admin.country.edit", compact("country"));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Country  $country
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $iso3 = $this->resolveCountryIso3($request->country);

        if (!$iso3) {
            return back()->with('warning', __('No country found with this CODE !').' '.__('Use ISO3 e.g. ARE for UAE, IND for India.'))->withInput();
        }

        $obj = Country::findorFail($id);
        $request->merge(['country' => $iso3]);

        $request->validate([
            "country" => 'required|min:3|max:3|unique:countries,country,' . $obj->id,
        ], [
            "country.required"  => __("Country name is required"),
            "country.min"       => __("Country code (ISO3) have 3 digit only"),
            "country.max"       => __('Country code (ISO3) have 3 digit only'),
            "country.unique"    => __("This country is already added !"),
        ]);

        $obj->country = $iso3;
        $value = $obj->save();

        if ($value) {
            session()->flash("category_message", __("Country has been updated !"));
            return redirect("admin/country/" . $id . "/edit");
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Country  $country
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $daa = new Country;
        $obj = $daa->findorFail($id);
        $value = $obj->delete();
        if ($value) {
            session()->flash("deleted", __("Country has been deleted"));
            return redirect("admin/country");
        }
    }
}

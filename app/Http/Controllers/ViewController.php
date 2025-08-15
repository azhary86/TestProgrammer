<?php

namespace App\Http\Controllers;

use App\Models\Topik;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Datasets;


class ViewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dataset.index',[
            'title' => 'dataset'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $topik = Topik::all();
        $dataset = Datasets::with('topik')->get();
        return view('dataset.create',compact("topik","dataset"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
            $validated = $request->validate([
                'id_topik' => 'required|exists:topik,id',
                'nama_dataset' => 'required|string|max:255',
                'files' => 'required|mimes=xlsx,xls|max:2048',
                'meta_data_info' => 'required|string|max:255',
            ]);
            
            //simpan file
            $path = $request->file('file')->store('datasets','public');

            Datasets::create([
                'id_topik' => $validated['id_topik'],
                'nama_dataset' => $validated['nama_dataset'],
                'files' => $path,
                'meta_data_info' => $validated['meta_data_info'],
            ]);

            return redirect()->route(dataset.show)->with('success','Data berhasil disimpan');
        } catch (\Exception $e){
            return redirect()->back()->with('failed','Gagal Simpan data!, error: '.$e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $dataset = Datasets::with('topik')->get();
        $topik = Topik::all();

        return view('dataset.show',compact("dataset","topik"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $dataset = Datasets::findOrFail($id);
        $topik = Topik::all();
        
        return view('dataset.edit',compact("data"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try{
            $validated = $request->validate([
                'id_topik' => 'required|exists:topik,id',
                'nama_dataset' => 'required|string|max:255',
                'files' => 'sometimes|mimes=xlsx,xls|max:2048',
                'meta_data_info' => 'required|string|max:255',
            ]);
            
            // retrieve file
            $data = Datasets::findOrFail($id);

            $data->update([
                'id_topik' => $request->id_topik,
                'nama_dataset' => $request->nama_dataset,
                'files' => $request->files,
                'meta_data_info' => $request->meta_data_info
            ]);

            return redirect()->route(dataset.show)->with('success','Data berhasil diupdate');

        } catch(\Exception $e){
            return redirect()->back()->with('failed','Gagal Update data!, error: '.$e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try{
            $data = Datasets::findOrFail($id);
            $data->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Sukses Delete Data!'
            ]);
        } catch (\Exception $e){
            return response()->json([
                'status' => 'failed',
                'message' => 'Gagal Delete Data!, terjadi error: '.$e->getMessage()
            ]);
        }
    }

    // public function temp_data(){
    //     $data = Datasets::onlyTrashed()->get();

    //     return view('dataset.temp_data',compact("data"));
    // }

    // public function restore($id){
    //     try{
    //         $data = Datasets::onlyTrashed()->where('id',$id);
    //         $data->restore();

    //         return redirect()->route(dataset.temp_data)->with('success','Data berhasil direstore');
    //     } catch (\Exception $e){
    //         return redirect()->back()->with('failed','Gagal Update data!, error: '.$e->getMessage());
    //     }
    // }
    // public function restore_all($id){
    //     try{
    //         $data = Datasets::onlyTrashed();
    //         $data->restore();

    //         return redirect()->route(dataset.temp_data)->with('success','Data berhasil direstore');
    //     } catch (\Exception $e){
    //         return redirect()->back()->with('failed','Gagal Update data!, error: '.$e->getMessage());
    //     }
    // }
}

<?php
namespace App\Http\Controllers;

use App\Models\Computer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ComputerController extends Controller
{
    public function index()
    {
        $computers = Computer::all();
        return view('computers.index', compact('computers'));
    }

    public function create()
    {
        return view('computers.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nomor_pc' => 'required|unique:computers',
        'status' => 'required'
    ]);

    $computer = Computer::create($request->all());

    // generate qr
    $fileName = 'qr_'.$computer->id.'.png';
    $path = 'qrcodes/'.$fileName;
    Storage::disk('public')->put($path, QrCode::format('png')->size(200)->generate($computer->nomor_pc));

    $computer->qr_code = $fileName;
    $computer->save();

    return redirect()->route('computers.index')->with('success','Komputer berhasil ditambahkan');
    }

    public function edit(Computer $computer)
    {
        return view('computers.edit', compact('computer'));
    }

    public function update(Request $request, Computer $computer)
    {
        $request->validate([
            'name' => 'required|unique:computers,name,'.$computer->id,
            'status' => 'required'
        ]);

        $computer->update($request->all());

        return redirect()->route('computers.index')->with('success','Komputer berhasil diupdate');
    }

    public function destroy(Computer $computer)
    {
        $computer->delete();
        return redirect()->route('computers.index')->with('success','Komputer berhasil dihapus');
    }
}

<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreTypeRequest;
use App\Http\Requests\UpdateTypeRequest;
use App\Models\Type;

class TypeController extends Controller
{
    public function index()
    {
        $types = Type::latest()->paginate(15);
        return view('types.index', compact('types'));
    }

    public function create()
    {
        return view('types.create');
    }

    public function store(StoreTypeRequest $request)
    {
        Type::create($request->validated());
        return redirect()->route('types.index')->with('success', 'Type created.');
    }

    public function edit(Type $type)
    {
        return view('types.edit', compact('type'));
    }

    public function update(UpdateTypeRequest $request, Type $type)
    {
        $type->update($request->validated());
        return redirect()->route('types.index')->with('success', 'Type updated.');
    }

    public function destroy(Type $type)
    {
        $type->delete();
        return redirect()->route('types.index')->with('success', 'Type deleted.');
    }
}

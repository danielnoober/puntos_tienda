<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nombre', 'like', '%' . $search . '%')
                ->orWhere('id_cliente', 'like', '%' . $search . '%');
        }

        $customers = $query->get();
        return view('customers.index', compact('customers'));
    }

    public function searchApi(Request $request)
    {
        $search = $request->get('term');
        $customer = Customer::where('id_cliente', $search)
            ->orWhere('nombre', 'like', '%' . $search . '%')
            ->first();

        if ($customer) {
            return response()->json([
                'found' => true,
                'customer' => $customer
            ]);
        }

        return response()->json(['found' => false]);
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_cliente' => 'required|unique:customers',
            'nombre' => 'required',
            'total_compra' => 'required|numeric',
            'puntos_acumulados' => 'required|numeric',
            'puntos_reclamados' => 'nullable|numeric',
            'total_puntos' => 'nullable|numeric',
            'foto' => 'nullable|image',
        ]);

        $data = $request->all();
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('customers', 'public');
        }

        Customer::create($data);

        return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'id_cliente' => 'required|unique:customers,id_cliente,' . $customer->id,
            'nombre' => 'required',
            'total_compra' => 'required|numeric',
            'puntos_acumulados' => 'required|numeric',
            'puntos_reclamados' => 'nullable|numeric',
            'total_puntos' => 'nullable|numeric',
            'foto' => 'nullable|image',
        ]);

        $data = $request->all();
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('customers', 'public');
        }

        $customer->update($data);

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index()
        {
                return response()->json(Lead::latest()->paginate(10));
                    }

                        public function store(Request $request)
                            {
                                    $validated = $request->validate([
                                                'name'   => 'required|string|max:255',
                                                            'email'  => 'required|email|unique:leads,email',
                                                                        'phone'  => 'nullable|string|max:20',
                                                                                    'status' => 'nullable|in:new,contacted,qualified,lost',
                                                                                            ]);
                                                                                                    $lead = Lead::create($validated);
                                                                                                            return response()->json($lead, 201);
                                                                                                                }

                                                                                                                    public function show($id)
                                                                                                                        {
                                                                                                                                $lead = Lead::find($id);
                                                                                                                                        if (!$lead) {
                                                                                                                                                    return response()->json(['message' => 'Lead not found'], 404);
                                                                                                                                                            }
                                                                                                                                                                    return response()->json($lead);
                                                                                                                                                                        }

                                                                                                                                                                            public function update(Request $request, $id)
                                                                                                                                                                                {
                                                                                                                                                                                        $lead = Lead::find($id);
                                                                                                                                                                                                if (!$lead) { ND 
                                                                                                                                                                                                            return response()->json(['message' => 'Lead not found'], 404);
                                                                                                                                                                                                                    }
                                                                                                                                                                                                                            $validated = $request->validate([
                                                                                                                                                                                                                                        'name'   => 'sometimes|required|string|max:255',
                                                                                                                                                                                                                                                    'email'  => 'sometimes|required|email|unique:leads,email,' . $id,
                                                                                                                                                                                                                                                                'phone'  => 'nullable|string|max:20',
                                                                                                                                                                                                                                                                            'status' => 'nullable|in:new,contacted,qualified,lost',
                                                                                                                                                                                                                                                                                    ]);
                                                                                                                                                                                                                                                                                            $lead->update($validated);
                                                                                                                                                                                                                                                                                                    return response()->json($lead);
                                                                                                                                                                                                                                                                                                        }

                                                                                                                                                                                                                                                                                                            public function destroy($id)
                                                                                                                                                                                                                                                                                                                {
                                                                                                                                                                                                                                                                                                                        $lead = Lead::find($id);
                                                                                                                                                                                                                                                                                                                                if (!$lead) {
                                                                                                                                                                                                                                                                                                                                            return response()->json(['message' => 'Lead not found'], 404);
                                                                                                                                                                                                                                                                                                                                                    }
                                                                                                                                                                                                                                                                                                                                                            $lead->delete();
                                                                                                                                                                                                                                                                                                                                                                    return response()->json(['message' => 'Lead deleted successfully']);
                                                                                                                                                                                                                                                                                                                                                                        }
                                                                                                                                                                                                                                                                                                                                                                        }
<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Insurances\StoreInsuranceBenefitsFormRequest;
use App\Http\Requests\Backend\Insurances\StoreInsuranceFormRequest;
use App\Http\Requests\Backend\Insurances\UpdateInsuranceFormRequest;
use App\Models\Insurance;
use App\Models\InsuranceBenefit;
use App\Services\InsuranceLogoService;
use Illuminate\Http\Request;
use App\Models\SupportTicket;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Route;
use Illuminate\Validation\ValidationException;

class InsuranceBackendController extends Controller
{
    // ========================================================================
    // =========================== index Function =============================
    // ========================================================================
    public function index(Request $request, Route $route)
    {
        try {
            $insurances = Insurance::orderBy('created_at', 'desc')->get();
            return view('admin.insurances.index', compact('insurances'));
        } catch (\Throwable $th) {
            $function_name =  $route->getActionName();
            $check_old_errors = new SupportTicket();
            $check_old_errors = $check_old_errors->select('*')->where([
                'error_location' => $th->getFile(),
                'error_description' => $th->getMessage(),
                'function_name' => $function_name,
                'error_line' => $th->getLine(),
            ])->get();

            if ($check_old_errors->count() == 0) {
                $new_error_ticket = SupportTicket::create([
                    'error_location' => $th->getFile(),
                    'error_description' => $th->getMessage(),
                    'function_name' => $function_name,
                    'error_line' =>  $th->getLine(),
                ]);
                $end_error_ticket = $new_error_ticket;
            } else {
                $end_error_ticket = $check_old_errors->first();
            }
            return view('errors.support_tickets', compact('th', 'function_name', 'end_error_ticket'));
        }
    }

    // ========================================================================
    // =========================== Create Function ============================
    // ========================================================================
    public function create(Route $route)
    {
        try {
            // get the next autoincrement id :
            $statement = DB::select("SHOW TABLE STATUS LIKE 'insurances'");
            $nextId = $statement[0]->Auto_increment;
            return view('admin.insurances.create', compact('nextId'));
        } catch (\Throwable $th) {
            $function_name =  $route->getActionName();
            $check_old_errors = new SupportTicket();
            $check_old_errors = $check_old_errors->select('*')->where([
                'error_location' => $th->getFile(),
                'error_description' => $th->getMessage(),
                'function_name' => $function_name,
                'error_line' => $th->getLine(),
            ])->get();

            if ($check_old_errors->count() == 0) {
                $new_error_ticket = SupportTicket::create([
                    'error_location' => $th->getFile(),
                    'error_description' => $th->getMessage(),
                    'function_name' => $function_name,
                    'error_line' =>  $th->getLine(),
                ]);
                $end_error_ticket = $new_error_ticket;
            } else {
                $end_error_ticket = $check_old_errors->first();
            }
            return view('errors.support_tickets', compact('th', 'function_name', 'end_error_ticket'));
        }
    }

    // ========================================================================
    // =========================== Store Function =============================
    // ========================================================================
    /**
     * Store a newly created insurance in storage.
     * @param StoreInsuranceFormRequest $request Contains: insurance_type, price, status, image
     */
    public function store(StoreInsuranceFormRequest $request, Route $route, InsuranceLogoService $logoService)
    {
        try {
            // Prepare Data - Using validated() to get validated data from FormRequest
            $validated = $request->validated();
            $created_data = [
                'insurance_type' => $validated['insurance_type'],
                'price' => $validated['price'],
                'status' => $validated['status'],
            ];

            // Upload Image Section :
            $newLogoPath = null;
            if ($request->hasFile('image')) {
                $newLogoPath = $logoService->store($request->file('image'));
                $created_data['image'] = $newLogoPath;
            }

            // Store in DB :
            try {
                DB::transaction(function () use ($created_data) {
                    Insurance::create($created_data);
                });
            } catch (\Throwable $th) {
                $this->discardFailedLogo($logoService, $newLogoPath);
                throw $th;
            }

            return redirect()->route('super_admin.insurances-index')->with('success', 'Record Added Successfully');
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (\Throwable $th) {
            $function_name =  $route->getActionName();
            $check_old_errors = new SupportTicket();
            $check_old_errors = $check_old_errors->select('*')->where([
                'error_location' => $th->getFile(),
                'error_description' => $th->getMessage(),
                'function_name' => $function_name,
                'error_line' => $th->getLine(),
            ])->get();

            if ($check_old_errors->count() == 0) {
                $new_error_ticket = SupportTicket::create([
                    'error_location' => $th->getFile(),
                    'error_description' => $th->getMessage(),
                    'function_name' => $function_name,
                    'error_line' =>  $th->getLine(),
                ]);
                $end_error_ticket = $new_error_ticket;
            } else {
                $end_error_ticket = $check_old_errors->first();
            }
            return view('errors.support_tickets', compact('th', 'function_name', 'end_error_ticket'));
        }
    }

    // ========================================================================
    // ============================ Show Function =============================
    // ========================================================================
    public function show($id, Route $route)
    {
        try {
            // $insurance = Insurance::with('projectWorkingEmployees')->find($id);
            $insurance = Insurance::find($id);
            if ($insurance) {
                return view('admin.insurances.show', compact('insurance'));
            } else {
                return redirect()->route('super_admin.insurances-index')->with('danger', 'This data is not in the records');
            }
        } catch (\Throwable $th) {
            $function_name =  $route->getActionName();
            $check_old_errors = new SupportTicket();
            $check_old_errors = $check_old_errors->select('*')->where([
                'error_location' => $th->getFile(),
                'error_description' => $th->getMessage(),
                'function_name' => $function_name,
                'error_line' => $th->getLine(),
            ])->get();

            if ($check_old_errors->count() == 0) {
                $new_error_ticket = SupportTicket::create([
                    'error_location' => $th->getFile(),
                    'error_description' => $th->getMessage(),
                    'function_name' => $function_name,
                    'error_line' =>  $th->getLine(),
                ]);
                $end_error_ticket = $new_error_ticket;
            } else {
                $end_error_ticket = $check_old_errors->first();
            }
            return view('errors.support_tickets', compact('th', 'function_name', 'end_error_ticket'));
        }
    }

    // ========================================================================
    // ============================ Edit Function =============================
    // ========================================================================
    public function edit($id, Route $route)
    {
        try {
            $insurance = Insurance::find($id);
            if ($insurance) {
                return view('admin.insurances.edit', compact('insurance'));
            } else {
                return redirect()->route('super_admin.insurances-index')->with('danger', 'This data is not in the records');
            }
        } catch (\Throwable $th) {
            $function_name =  $route->getActionName();
            $check_old_errors = new SupportTicket();
            $check_old_errors = $check_old_errors->select('*')->where([
                'error_location' => $th->getFile(),
                'error_description' => $th->getMessage(),
                'function_name' => $function_name,
                'error_line' => $th->getLine(),
            ])->get();

            if ($check_old_errors->count() == 0) {
                $new_error_ticket = SupportTicket::create([
                    'error_location' => $th->getFile(),
                    'error_description' => $th->getMessage(),
                    'function_name' => $function_name,
                    'error_line' =>  $th->getLine(),
                ]);
                $end_error_ticket = $new_error_ticket;
            } else {
                $end_error_ticket = $check_old_errors->first();
            }
            return view('errors.support_tickets', compact('th', 'function_name', 'end_error_ticket'));
        }
    }

    // ========================================================================
    // =========================== Update Function ============================
    // ========================================================================
    /**
     * Update the specified insurance in storage.
     * @param UpdateInsuranceFormRequest $request Contains: insurance_type, price, status, image (optional)
     */
    public function update($id, UpdateInsuranceFormRequest $request, Route $route, InsuranceLogoService $logoService)
    {
        try {
            $insurance = Insurance::find($id);
            if ($insurance) {
                // Prepare Data - Using validated() to get validated data from FormRequest
                $validated = $request->validated();
                $updated_data = [
                    'insurance_type' => $validated['insurance_type'],
                    'price' => $validated['price'],
                    'status' => $validated['status'],
                ];

                // Upload Image Section :
                $newLogoPath = null;
                $oldLogoPath = $insurance->image;
                if ($request->hasFile('image')) {
                    $newLogoPath = $logoService->store($request->file('image'));
                    $updated_data['image'] = $newLogoPath;
                }

                // Update in DB :
                try {
                    DB::transaction(function () use ($updated_data, $insurance) {
                        $insurance->update($updated_data);
                    });
                } catch (\Throwable $th) {
                    $this->discardFailedLogo($logoService, $newLogoPath);
                    throw $th;
                }

                if ($newLogoPath !== null && $oldLogoPath !== $newLogoPath) {
                    DB::afterCommit(fn () => $logoService->deleteIfUnused($oldLogoPath));
                }

                return redirect()->route('super_admin.insurances-index')->with('success', 'The data has been successfully updated');
            } else {
                return redirect()->route('super_admin.insurances-index')->with('danger', 'This record does not exist in the records');
            }

        } catch (ValidationException $exception) {
            throw $exception;
        } catch (\Throwable $th) {
            $function_name =  $route->getActionName();
            $check_old_errors = new SupportTicket();
            $check_old_errors = $check_old_errors->select('*')->where([
                'error_location' => $th->getFile(),
                'error_description' => $th->getMessage(),
                'function_name' => $function_name,
                'error_line' => $th->getLine(),
            ])->get();

            if ($check_old_errors->count() == 0) {
                $new_error_ticket = SupportTicket::create([
                    'error_location' => $th->getFile(),
                    'error_description' => $th->getMessage(),
                    'function_name' => $function_name,
                    'error_line' =>  $th->getLine(),
                ]);
                $end_error_ticket = $new_error_ticket;
            } else {
                $end_error_ticket = $check_old_errors->first();
            }
            return view('errors.support_tickets', compact('th', 'function_name', 'end_error_ticket'));
        }
    }

    private function discardFailedLogo(InsuranceLogoService $logoService, ?string $path): void
    {
        if ($path === null) {
            return;
        }

        try {
            $logoService->deleteIfUnused($path);
        } catch (\Throwable $cleanupException) {
            report($cleanupException);
        }
    }

    // ========================================================================
    // ======================== Soft Delete Function ==========================
    // ========================================================================
    public function softDelete($id, Route $route)
    {
        try {
            $insurance = Insurance::find($id);
            if ($insurance) {
                DB::transaction(function () use ($insurance) {
                    $insurance->delete();
                });
                return redirect()->route('super_admin.insurances-index')->with('success', 'The Deletion process has been successful');
            } else {
                return redirect()->back()->with('danger', 'This data is not in the records');
            }
        } catch (\Throwable $th) {
            $function_name =  $route->getActionName();
            $check_old_errors = new SupportTicket();
            $check_old_errors = $check_old_errors->select('*')->where([
                'error_location' => $th->getFile(),
                'error_description' => $th->getMessage(),
                'function_name' => $function_name,
                'error_line' => $th->getLine(),
            ])->get();

            if ($check_old_errors->count() == 0) {
                $new_error_ticket = SupportTicket::create([
                    'error_location' => $th->getFile(),
                    'error_description' => $th->getMessage(),
                    'function_name' => $function_name,
                    'error_line' =>  $th->getLine(),
                ]);
                $end_error_ticket = $new_error_ticket;
            } else {
                $end_error_ticket = $check_old_errors->first();
            }
            return view('errors.support_tickets', compact('th', 'function_name', 'end_error_ticket'));
        }
    }

    // ========================================================================
    // ====================== Show Soft Delete Function =======================
    // ========================================================================
    public function showSoftDelete(Request $request, Route $route)
    {
        try {
            $insurances = new Insurance();
            $insurances = $insurances->onlyTrashed()->select('*')->orderBy('created_at', 'asc')->get();
            return view('admin.insurances.trashed', compact('insurances'));
        } catch (\Throwable $th) {
            $function_name =  $route->getActionName();
            $check_old_errors = new SupportTicket();
            $check_old_errors = $check_old_errors->select('*')->where([
                'error_location' => $th->getFile(),
                'error_description' => $th->getMessage(),
                'function_name' => $function_name,
                'error_line' => $th->getLine(),
            ])->get();

            if ($check_old_errors->count() == 0) {
                $new_error_ticket = SupportTicket::create([
                    'error_location' => $th->getFile(),
                    'error_description' => $th->getMessage(),
                    'function_name' => $function_name,
                    'error_line' =>  $th->getLine(),
                ]);
                $end_error_ticket = $new_error_ticket;
            } else {
                $end_error_ticket = $check_old_errors->first();
            }
            return view('errors.support_tickets', compact('th', 'function_name', 'end_error_ticket'));
        }
    }

    // ========================================================================
    // ==================== Soft Delete Restore Function ======================
    // ========================================================================
    public function softDeleteRestore($id, Route $route)
    {
        try {
            $insurance = Insurance::onlyTrashed()->find($id);
            if ($insurance) {
                DB::transaction(function () use ($insurance) {
                    $insurance->restore();
                });
                return redirect()->route('super_admin.insurances-showSoftDelete')->with('success', 'Restore Completed Successfully');
            } else {
                return redirect()->back()->with('danger', 'This section does not exist in the records');
            }
        } catch (\Throwable $th) {
            $function_name =  $route->getActionName();
            $check_old_errors = new SupportTicket();
            $check_old_errors = $check_old_errors->select('*')->where([
                'error_location' => $th->getFile(),
                'error_description' => $th->getMessage(),
                'function_name' => $function_name,
                'error_line' => $th->getLine(),
            ])->get();

            if ($check_old_errors->count() == 0) {
                $new_error_ticket = SupportTicket::create([
                    'error_location' => $th->getFile(),
                    'error_description' => $th->getMessage(),
                    'function_name' => $function_name,
                    'error_line' =>  $th->getLine(),
                ]);
                $end_error_ticket = $new_error_ticket;
            } else {
                $end_error_ticket = $check_old_errors->first();
            }
            return view('errors.support_tickets', compact('th', 'function_name', 'end_error_ticket'));
        }
    }

    // ========================================================================
    // ====================== Active/Inactive Single ==========================
    // ========================================================================
    public function activeInactiveSingle($id, Route $route)
    {
        try {
            $insurance = Insurance::find($id);
            if ($insurance) {
                if ($insurance->status == 'Active') {
                    $insurance->status = 2;  // 2 => Inactive
                } elseif ($insurance->status == 'Inactive') {
                    $insurance->status = 1;  // 1 => Active
                }
                $insurance->save();
                return redirect()->back()->with('success', 'The process has successfully');
            } else {
                return redirect()->back()->with('danger', 'This data is not in the records');
            }
        } catch (\Throwable $th) {
            $function_name =  $route->getActionName();
            $check_old_errors = new SupportTicket();
            $check_old_errors = $check_old_errors->select('*')->where([
                'error_location' => $th->getFile(),
                'error_description' => $th->getMessage(),
                'function_name' => $function_name,
                'error_line' => $th->getLine(),
            ])->get();

            if ($check_old_errors->count() == 0) {
                $new_error_ticket = SupportTicket::create([
                    'error_location' => $th->getFile(),
                    'error_description' => $th->getMessage(),
                    'function_name' => $function_name,
                    'error_line' =>  $th->getLine(),
                ]);
                $end_error_ticket = $new_error_ticket;
            } else {
                $end_error_ticket = $check_old_errors->first();
            }
            return view('errors.support_tickets', compact('th', 'function_name', 'end_error_ticket'));
        }
    }

    // ========================================================================
    // ================== Add Insurance Benefits Function =====================
    // ========================================================================
    /**
     * Add a benefit to an insurance.
     * @param StoreInsuranceBenefitsFormRequest $request Contains: benefit_title
     */
    public function addInsuranceBenefit(StoreInsuranceBenefitsFormRequest $request, $id, Route $route)
    {
        try {
            $insurance = Insurance::find($id);
            if ($insurance) {
                $validated = $request->validated();
                $request_data = [
                    'insurance_id' => $id,
                    'benefit_title' => $validated['benefit_title'],
                ];
                DB::transaction(function () use ($request_data) {
                    InsuranceBenefit::create($request_data);
                });
                return redirect()->back()->with('success', 'The data has been successfully Added');
            } else {
                return redirect()->back()->with('danger', 'This record does not exist in the records');
            }
        } catch (\Throwable $th) {
            $function_name =  $route->getActionName();
            $check_old_errors = new SupportTicket();
            $check_old_errors = $check_old_errors->select('*')->where([
                'error_location' => $th->getFile(),
                'error_description' => $th->getMessage(),
                'function_name' => $function_name,
                'error_line' => $th->getLine(),
            ])->get();

            if ($check_old_errors->count() == 0) {
                $new_error_ticket = SupportTicket::create([
                    'error_location' => $th->getFile(),
                    'error_description' => $th->getMessage(),
                    'function_name' => $function_name,
                    'error_line' =>  $th->getLine(),
                ]);
                $end_error_ticket = $new_error_ticket;
            } else {
                $end_error_ticket = $check_old_errors->first();
            }
            return view('errors.support_tickets', compact('th', 'function_name', 'end_error_ticket'));
        }
    }

    // ========================================================================
    // ==================== Delete Other Attachments Function =================
    // =========================Created By :Ahmad Abdulmonem Obeidat ==========
    // ========================================================================
    public function deleteInsuranceBenefit($id, Route $route)
    {
        try {
            $insuranceBenefit = InsuranceBenefit::find($id);
            if ($insuranceBenefit) {
                DB::transaction(function () use ($insuranceBenefit) {
                    $insuranceBenefit->delete();
                });
                return redirect()->back()->with('success', 'Deleted Successfully');
            } else {
                return redirect()->back()->with('danger', 'This record does not exist in the records');
            }
        } catch (\Throwable $th) {
            $function_name =  $route->getActionName();
            $check_old_errors = new SupportTicket();
            $check_old_errors = $check_old_errors->select('*')->where([
                'error_location' => $th->getFile(),
                'error_description' => $th->getMessage(),
                'function_name' => $function_name,
                'error_line' => $th->getLine(),
            ])->get();
            if ($check_old_errors->count() == 0) {
                $new_error_ticket = SupportTicket::create([
                    'error_location' => $th->getFile(),
                    'error_description' => $th->getMessage(),
                    'function_name' => $function_name,
                    'error_line' =>  $th->getLine(),
                ]);
                $end_error_ticket = $new_error_ticket;
            } else {
                $end_error_ticket = $check_old_errors->first();
            }
            return view('errors.support_tickets', compact('th', 'function_name', 'end_error_ticket'));
        }
    }
}

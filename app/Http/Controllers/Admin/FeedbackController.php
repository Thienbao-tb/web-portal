<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FeedbackController extends Controller
{
    /**
     * Format device info for display
     */
    private function formatDeviceInfo($deviceInfo)
    {
        if (!$deviceInfo) {
            return ['display' => 'N/A', 'full' => ''];
        }

        // Try to parse as JSON (from web)
        $parsed = json_decode($deviceInfo, true);
        if (is_array($parsed) && json_last_error() === JSON_ERROR_NONE) {
            // Web format
            $browser = $parsed['browser'] ?? '';
            $os = $parsed['os'] ?? '';
            $osVersion = $parsed['os_version'] ?? '';
            $deviceType = $parsed['device_type'] ?? '';

            $display = trim("$browser, $os $osVersion");
            if ($deviceType && $deviceType !== 'desktop') {
                $display .= " ($deviceType)";
            }

            return ['display' => $display, 'full' => $deviceInfo];
        }

        // App format (plain text) - already short, display as is
        return ['display' => $deviceInfo, 'full' => $deviceInfo];
    }

    public function index(Request $request)
    {
        try {
            $query = DB::table('customer_feedbacks')
                ->join('users', 'customer_feedbacks.customer_id', '=', 'users.id')
                ->join('customers', 'users.id_customer', '=', 'customers.id')
                ->select([
                    'customer_feedbacks.id',
                    'customer_feedbacks.customer_id',
                    'customer_feedbacks.created_at',
                    'customers.name',
                    'customers.customer_code',
                    'customer_feedbacks.subject',
                    'customer_feedbacks.content',
                    'customer_feedbacks.status',
                    'customer_feedbacks.device_info',
                    'customer_feedbacks.app_version',
                ])
                ->orderBy('customer_feedbacks.created_at', 'desc');

            // Filter by customer name
            if ($request->filled('search_customer')) {
                $query->where('customers.name', 'like', '%' . $request->search_customer . '%');
            }

            // Filter by subject
            if ($request->filled('search_subject')) {
                $query->where('customer_feedbacks.subject', $request->search_subject);
            }

            // Filter by content
            if ($request->filled('search_content')) {
                $query->where('customer_feedbacks.content', 'like', '%' . $request->search_content . '%');
            }

            // Filter by status
            if ($request->filled('filter_status')) {
                $query->where('customer_feedbacks.status', $request->filter_status);
            }

            $feedbacks = $query->get()->map(function ($feedback) {
                $deviceFormatted = $this->formatDeviceInfo($feedback->device_info);
                $feedback->device_info_display = $deviceFormatted['display'];
                $feedback->device_info_full = $deviceFormatted['full'];
                return $feedback;
            });

            // Calculate statistics
            $stats = [
                'new' => DB::table('customer_feedbacks')->where('status', 'new')->count(),
                'in_progress' => DB::table('customer_feedbacks')->where('status', 'in_progress')->count(),
                'resolved' => DB::table('customer_feedbacks')->where('status', 'resolved')->count(),
                'closed' => DB::table('customer_feedbacks')->where('status', 'closed')->count(),
            ];
            // dd($feedbacks);
            // If AJAX request, return JSON
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'feedbacks' => $feedbacks,
                    'stats' => $stats,
                    'total' => $feedbacks->count()
                ]);
            }



            return view('admin.feedback.index', compact('feedbacks', 'stats'));
        } catch (\Exception $e) {
            Log::error('Error fetching feedbacks: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Có lỗi xảy ra khi tải dữ liệu',
                    'error' => $e->getMessage()
                ], 500);
            }

            $feedbacks = collect();
            $stats = ['new' => 0, 'in_progress' => 0, 'resolved' => 0, 'closed' => 0];
            return view('admin.feedback.index', compact('feedbacks', 'stats'));
        }
    }

    public function show($id)
    {
        try {
            $feedback = DB::table('customer_feedbacks')
                ->join('users', 'customer_feedbacks.customer_id', '=', 'users.id')
                ->join('customers', 'users.id_customer', '=', 'customers.id')
                ->select([
                    'customer_feedbacks.id',
                    'customer_feedbacks.customer_id',
                    'customer_feedbacks.created_at',
                    'customer_feedbacks.updated_at',
                    'customers.name',
                    'customers.customer_code',
                    'customers.company',
                    'customers.phone',
                    'customers.email',
                    'customers.address',
                    'customer_feedbacks.subject',
                    'customer_feedbacks.content',
                    'customer_feedbacks.status',
                    'customer_feedbacks.device_info',
                    'customer_feedbacks.app_version',
                ])
                ->where('customer_feedbacks.id', $id)
                ->first();

            if (!$feedback) {
                return redirect()->route('admin.feedback.index')
                    ->with('error', 'Không tìm thấy góp ý');
            }

            // Format device info for display
            $deviceFormatted = $this->formatDeviceInfo($feedback->device_info);
            $feedback->device_info_display = $deviceFormatted['display'];
            $feedback->device_info_full = $deviceFormatted['full'];

            return view('admin.feedback.detail', compact('feedback'));
        } catch (\Exception $e) {
            Log::error('Error fetching feedback detail: ' . $e->getMessage());
            return redirect()->route('admin.feedback.index')
                ->with('error', 'Có lỗi xảy ra khi tải dữ liệu');
        }
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $request->validate([
                'status' => 'required|in:new,in_progress,resolved,closed'
            ]);

            DB::table('customer_feedbacks')
                ->where('id', $id)
                ->update([
                    'status' => $request->status,
                    'updated_at' => now()
                ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Cập nhật trạng thái thành công'
                ]);
            }

            return redirect()->route('admin.feedback.show', $id)
                ->with('success', 'Cập nhật trạng thái thành công');
        } catch (\Exception $e) {
            Log::error('Error updating feedback status: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Có lỗi xảy ra khi cập nhật'
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi cập nhật trạng thái');
        }
    }
}

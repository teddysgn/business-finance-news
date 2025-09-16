<?php

namespace Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Modules\Admin\Models\EmailTemplate;

class EmailTemplateController extends MasterAdminController
{
    public function __construct()
    {
        $this->middleware('auth');
        // Add permission middleware for email template management
        $this->middleware('permission:email_template.view')->only(['index', 'preview']);
        $this->middleware('permission:email_template.create')->only(['create', 'store']);
        $this->middleware('permission:email_template.edit')->only(['edit', 'update', 'toggleStatus']);
        $this->middleware('permission:email_template.delete')->only(['destroy']);
    }

    /**
     * Display a listing of email templates.
     */
    public function index()
    {
        $templates = EmailTemplate::orderBy('created_at', 'desc')->paginate(10);

        return view('Admin::email-template.index', compact('templates'));
    }

    /**
     * Show the form for creating a new email template.
     */
    public function create()
    {
        $availableVariables = EmailTemplate::getAvailableVariables();

        return view('Admin::email-template.create', compact('availableVariables'));
    }

    /**
     * Store a newly created email template.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:template_email,slug',
            'email_subject' => 'required|string|max:255',
            'content' => 'required|string',
        ], [
            'title.required' => 'Vui lòng nhập tiêu đề template',
            'slug.unique' => 'Slug này đã tồn tại',
            'email_subject.required' => 'Vui lòng nhập tiêu đề email',
            'content.required' => 'Vui lòng nhập nội dung email',
        ]);

        try {
            $slug = $request->slug ?: Str::slug($request->title);

            // Check if slug exists
            if (EmailTemplate::where('slug', $slug)->exists()) {
                $slug = $slug . '-' . time();
            }

            $template = EmailTemplate::create([
                'title' => $request->title,
                'slug' => $slug,
                'subject' => $request->email_subject,
                'content' => $request->content,
                'is_active' => $request->has('is_active'),
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            Log::info('Email template created', [
                'template_id' => $template->id,
                'title' => $template->title,
                'created_by' => Auth::id(),
            ]);

            return redirect()->route('admin.email-template.index')
                ->with('success', 'Template email đã được tạo thành công!');
        } catch (\Exception $e) {
            Log::error('Error creating email template', [
                'error' => $e->getMessage(),
                'request' => $request->all(),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra khi tạo template: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified email template.
     */
    public function edit($id)
    {
        $template = EmailTemplate::findOrFail($id);
        $availableVariables = EmailTemplate::getAvailableVariables();

        return view('Admin::email-template.edit', compact('template', 'availableVariables'));
    }

    /**
     * Update the specified email template.
     */
    public function update(Request $request, $id)
    {
        $template = EmailTemplate::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:template_email,slug,' . $id,
            'email_subject' => 'required|string|max:255',
            'content' => 'required|string',
        ], [
            'title.required' => 'Vui lòng nhập tiêu đề template',
            'slug.unique' => 'Slug này đã tồn tại',
            'email_subject.required' => 'Vui lòng nhập tiêu đề email',
            'content.required' => 'Vui lòng nhập nội dung email',
        ]);

        try {
            $slug = $request->slug ?: Str::slug($request->title);

            // Check if slug exists (exclude current record)
            if (EmailTemplate::where('slug', $slug)->where('id', '!=', $id)->exists()) {
                $slug = $slug . '-' . time();
            }

            $template->update([
                'title' => $request->title,
                'slug' => $slug,
                'subject' => $request->email_subject,
                'content' => $request->content,
                'is_active' => $request->has('is_active'),
                'updated_by' => Auth::id(),
            ]);

            Log::info('Email template updated', [
                'template_id' => $template->id,
                'title' => $template->title,
                'updated_by' => Auth::id(),
            ]);

            return redirect()->route('admin.email-template.index')
                ->with('success', 'Template email đã được cập nhật thành công!');
        } catch (\Exception $e) {
            Log::error('Error updating email template', [
                'template_id' => $id,
                'error' => $e->getMessage(),
                'request' => $request->all(),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra khi cập nhật template: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified email template.
     */
    public function destroy($id)
    {
        try {
            $template = EmailTemplate::findOrFail($id);
            $templateTitle = $template->title;

            $template->delete();

            Log::info('Email template deleted', [
                'template_id' => $id,
                'title' => $templateTitle,
                'deleted_by' => Auth::id(),
            ]);

            return redirect()->route('admin.email-template.index')
                ->with('success', 'Template email đã được xóa thành công!');
        } catch (\Exception $e) {
            Log::error('Error deleting email template', [
                'template_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi xóa template: ' . $e->getMessage());
        }
    }

    /**
     * Toggle active status of email template.
     */
    public function toggleStatus($id)
    {
        try {
            $template = EmailTemplate::findOrFail($id);
            $template->update([
                'is_active' => !$template->is_active,
                'updated_by' => Auth::id(),
            ]);

            $status = $template->is_active ? 'kích hoạt' : 'vô hiệu hóa';

            Log::info('Email template status toggled', [
                'template_id' => $id,
                'new_status' => $template->is_active,
                'updated_by' => Auth::id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => "Template đã được {$status} thành công!",
                'is_active' => $template->is_active,
            ]);
        } catch (\Exception $e) {
            Log::error('Error toggling email template status', [
                'template_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Preview email template with sample data.
     */
    public function preview($id)
    {
        $template = EmailTemplate::findOrFail($id);

        // Sample data for preview
        $sampleData = [
            'user_name' => 'Nguyễn Văn A',
            'user_email' => 'user@example.com',
            'company_name' => 'Công ty ABC',
            'company_email' => 'info@company.com',
            'company_phone' => '0123456789',
            'company_address' => '123 Đường ABC, TP.HCM',
            'current_date' => now()->format('d/m/Y'),
            'current_year' => now()->year,
            'verification_link' => url('/verify-email'),
            'reset_password_link' => url('/reset-password'),
            'login_link' => url('/login'),
        ];

        $content = $template->getContentWithVariables($sampleData);

        return view('Admin::email-template.preview', [
            'template' => $template,
            'content' => $content,
            'sampleData' => $sampleData,
        ]);
    }
}

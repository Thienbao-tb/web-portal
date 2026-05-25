<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePromotionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PromotionTextController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) ($request->input('per_page', 10));
        $page    = (int) ($request->input('page', 1));
        $search  = $request->input('search', '');
        $status  = $request->input('status', '');
        $offset  = ($page - 1) * $perPage;

        $where  = ' WHERE 1=1 ';
        $params = [];

        if ($search !== '') {
            $where .= ' AND title LIKE :search ';
            $params[':search'] = '%' . $search . '%';
        }

        if ($status !== '') {
            $where .= ' AND status = :status ';
            $params[':status'] = (int) $status;
        }

        $countSql = "SELECT COUNT(*) as total FROM promotions" . $where;
        $total    = DB::selectOne($countSql, $params)->total;

        $sql = "SELECT id, title, thumbnail, start_date, end_date, status, created_at
                FROM promotions" . $where . "
                ORDER BY created_at DESC
                LIMIT " . (int) $perPage . " OFFSET " . (int) $offset;

        $promotions = DB::select($sql, $params);
        $totalPages = $perPage > 0 ? (int) ceil($total / $perPage) : 1;

        if ($request->ajax()) {
            return response()->json([
                'success'     => true,
                'promotions'  => $promotions,
                'total'       => $total,
                'totalPages'  => $totalPages,
                'currentPage' => $page,
                'perPage'     => $perPage,
            ]);
        }

        return view('admin.promotion_text.index', compact('promotions', 'total', 'totalPages', 'page', 'perPage'));
    }

    public function create()
    {
        return view('admin.promotion_text.create');
    }

    public function store(StorePromotionRequest $request)
    {
        $validated = $request->validated();

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('promotion_image'), $fileName);
            $thumbnailPath = 'promotion_image/' . $fileName;
        }

        $sql = "
            INSERT INTO promotions (title, content_html, thumbnail, is_show_home, start_date, end_date, status, created_at, updated_at)
            VALUES (:title, :content_html, :thumbnail, :is_show_home, :start_date, :end_date, :status, NOW(), NOW())
        ";

        DB::statement($sql, [
            ':title'        => $validated['title'],
            ':content_html' => $validated['content_html'],
            ':thumbnail'    => $thumbnailPath,
            ':is_show_home' => $thumbnailPath ? ($validated['is_show_home'] ?? 0) : 0,
            ':start_date'   => $validated['start_date'] ?? null,
            ':end_date'     => $validated['end_date']   ?? null,
            ':status'       => $validated['status'] ?? 1,
        ]);

        return redirect()
            ->route('admin.promotion-text.index')
            ->with('success', 'Tạo khuyến mãi thành công!');
    }

    public function edit($id)
    {
        $sql = "SELECT * FROM promotions WHERE id = :id LIMIT 1";
        $promotion = DB::selectOne($sql, [':id' => $id]);

        if (!$promotion) {
            return redirect()->route('admin.promotion-text.index')->with('error', 'Không tìm thấy khuyến mãi.');
        }

        return view('admin.promotion_text.edit', compact('promotion'));
    }

    public function update(StorePromotionRequest $request, $id)
    {
        $validated = $request->validated();

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $old = DB::selectOne("SELECT thumbnail FROM promotions WHERE id = :id", [':id' => $id]);
            if ($old && $old->thumbnail && file_exists(public_path($old->thumbnail))) {
                unlink(public_path($old->thumbnail));
            }
            $file = $request->file('thumbnail');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('promotion_image'), $fileName);
            $thumbnailPath = 'promotion_image/' . $fileName;
        }

        $sql = "
            UPDATE promotions
            SET title = :title,
                content_html = :content_html,
                " . ($thumbnailPath ? "thumbnail = :thumbnail," : "") . "
                is_show_home = :is_show_home,
                start_date = :start_date,
                end_date = :end_date,
                status = :status,
                updated_at = NOW()
            WHERE id = :id
        ";

        $params = [
            ':title'        => $validated['title'],
            ':content_html' => $validated['content_html'],
            ':is_show_home' => ($thumbnailPath || $this->hasExistingThumbnail($id)) ? ($validated['is_show_home'] ?? 0) : 0,
            ':start_date'   => $validated['start_date'] ?? null,
            ':end_date'     => $validated['end_date']   ?? null,
            ':status'       => $validated['status'] ?? 1,
            ':id'           => $id,
        ];

        if ($thumbnailPath) {
            $params[':thumbnail'] = $thumbnailPath;
        }

        DB::statement($sql, $params);

        return redirect()
            ->route('admin.promotion-text.index')
            ->with('success', 'Cập nhật khuyến mãi thành công!');
    }

    private function hasExistingThumbnail($id): bool
    {
        $row = DB::selectOne("SELECT thumbnail FROM promotions WHERE id = :id", [':id' => $id]);
        return $row && !empty($row->thumbnail);
    }

    public function destroy($id)
    {
        $old = DB::selectOne("SELECT thumbnail FROM promotions WHERE id = :id", [':id' => $id]);
        if ($old && $old->thumbnail && file_exists(public_path($old->thumbnail))) {
            unlink(public_path($old->thumbnail));
        }

        $sql = "DELETE FROM promotions WHERE id = :id";
        DB::statement($sql, [':id' => $id]);

        return redirect()
            ->route('admin.promotion-text.index')
            ->with('success', 'Xóa khuyến mãi thành công!');
    }
}

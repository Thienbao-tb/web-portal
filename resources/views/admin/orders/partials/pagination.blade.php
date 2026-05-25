<div class="pagination-info">
    <div class="per-page-selector">
        <label for="perPageSelect">Hiển thị:</label>
        <select id="perPageSelect" onchange="changePerPage(this.value)">
            <option value="10" {{ request('per_page', 15) == 10 ? 'selected' : '' }}>10</option>
            <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15</option>
            <option value="25" {{ request('per_page', 15) == 25 ? 'selected' : '' }}>25</option>
            <option value="50" {{ request('per_page', 15) == 50 ? 'selected' : '' }}>50</option>
            <option value="100" {{ request('per_page', 15) == 100 ? 'selected' : '' }}>100</option>
            <option value="all"
                {{ request('per_page', 15) == 'all' || request('per_page') == 9999 ? 'selected' : '' }}>Tất cả</option>
        </select>
        <span>bản ghi</span>
    </div>
    <div id="paginationInfo"></div>
</div>
<ul class="pagination" id="pagination"></ul>

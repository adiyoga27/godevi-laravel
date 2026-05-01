@if($status == 'published')<span class="badge badge-success">Published</span>
@elseif($status == 'draft')<span class="badge badge-warning">Draft</span>
@else<span class="badge badge-secondary">Archived</span>@endif

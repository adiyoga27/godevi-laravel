<a href="{{ route('admin.portfolio.edit', $row->id) }}" class="btn btn-info btn-sm"><i class="fas fa-edit"></i></a>
<button class="btn btn-danger btn-sm btn-delete" data-id="{{ $row->id }}" data-url="{{ route('admin.portfolio.destroy', $row->id) }}"><i class="fas fa-trash"></i></button>

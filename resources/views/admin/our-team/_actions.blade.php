<a href="{{ route('admin.our-team.edit', $row->id) }}" class="btn btn-info btn-sm"><i class="fas fa-edit"></i></a>
<button class="btn btn-danger btn-sm btn-delete" data-id="{{ $row->id }}" data-url="{{ route('admin.our-team.destroy', $row->id) }}"><i class="fas fa-trash"></i></button>

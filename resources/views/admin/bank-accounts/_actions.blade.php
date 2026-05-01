<a href="{{ route('admin.bank-accounts.edit', $row->id) }}" class="btn btn-info btn-sm"><i class="fas fa-edit"></i></a>
<button class="btn btn-danger btn-sm btn-delete" data-id="{{ $row->id }}" data-url="{{ route('admin.bank-accounts.destroy', $row->id) }}"><i class="fas fa-trash"></i></button>

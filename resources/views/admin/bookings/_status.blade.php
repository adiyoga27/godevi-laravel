@if($status == 'paid')<span class="badge badge-success">Paid</span>
@elseif($status == 'confirmed')<span class="badge badge-primary">Confirmed</span>
@elseif($status == 'cancelled')<span class="badge badge-danger">Cancelled</span>
@elseif($status == 'expired')<span class="badge badge-dark">Expired</span>
@elseif($status == 'refunded')<span class="badge badge-info">Refunded</span>
@else<span class="badge badge-warning">Pending</span>@endif

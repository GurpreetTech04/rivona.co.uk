@extends('layouts.admin')
@section('content')
<style>
    .table-transaction > tbody > tr:nth-of-type(odd) {
        background-color: #f5f5f5;
    }
    .badge {
        padding: 0.5em 1em;
        font-weight: 500;
    }
    .table > :not(caption) > * > * {
        padding: 0.75rem;
        vertical-align: middle;
    }
    .pname {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .pname .image {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        overflow: hidden;
    }
    .pname .image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .my-account__address-item__detail p {
        margin-bottom: 0.5rem;
    }
    .transaction-status {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .transaction-status .badge {
        padding: 0.5em 1em;
        font-weight: 500;
        border-radius: 0.25rem;
    }
    .transaction-status .icon {
        font-size: 1rem;
    }
</style>

<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Order Details</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li>
                    <a href="{{ route('admin.index') }}">
                        <div class="text-tiny">Dashboard</div>
                    </a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <div class="text-tiny">Order Items</div>
                </li>
            </ul>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="wg-box">
            <div class="flex items-center justify-between gap10 flex-wrap">
                <div class="wg-filter flex-grow">
                    <h5>Ordered Details</h5>
                </div>
                <a class="tf-button style-1 w208" href="{{ route('admin.orders') }}">Back</a>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <tr>
                        <th>Order No</th>
                        <td>{{ $order->id }}</td>
                        <th>Mobile</th>
                        <td>{{ $order->phone }}</td>
                        <th>Zip Code</th>
                        <td>{{ $order->zip }}</td>
                    </tr>
                    <tr>
                        <th>Order Date</th>
                        <td>{{ $order->created_at }}</td>
                        <th>Delivered Date</th>
                        <td>{{ $order->delivered_date }}</td>
                        <th>Canceled Date</th>
                        <td>{{ $order->canceled_date }}</td>
                    </tr>
                    <tr>
                        <th>Order Status</th>
                        <td colspan="3">
                            @if($order->status == 'delivered')
                                <span class="badge bg-success">Delivered</span>
                            @elseif($order->status == 'canceled')
                                <span class="badge bg-danger">Canceled</span>
                            @elseif($order->status == 'pending')
                                <span class="badge bg-primary">Pending</span>
                            @elseif($order->status == 'shipped')
                                <span class="badge bg-info">Shipped</span>
                            @else
                                <span class="badge bg-secondary">Ordered</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="wg-box">
            <div class="flex items-center justify-between gap10 flex-wrap">
                <div class="wg-filter flex-grow">
                    <h5>Ordered Items</h5>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th class="text-center">Price</th>
                            <th class="text-center">Quantity</th>
                            <th class="text-center">SKU</th>
                            <th class="text-center">Category</th>
                            <th class="text-center">Brand</th>
                            <th class="text-center">Options</th>
                            <th class="text-center">Return Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orderItems as $item)
                        <tr>
                            <td class="pname">
                                <div class="image">
                                    <img src="{{ asset('public/uploads/products/thumbnails') }}/{{ $item->product->image }}"
                                         alt="{{ $item->product->name }}"
                                         class="image">
                                </div>
                                <div class="name">
                                    <a href="{{ route('shop.product.details',['product_slug'=>$item->product->slug]) }}"
                                       target="_blank"
                                       class="body-title-2">{{ $item->product->name }}</a>
                                </div>
                            </td>
                            <td class="text-center">£{{ $item->price }}</td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-center">{{ $item->product->sku }}</td>
                            <td class="text-center">{{ $item->product->category->name }}</td>
                            <td class="text-center">{{ $item->product->brand->name }}</td>
                            <td class="text-center">
                                <div class="options">
                                    @if($item->options)
                                        @foreach(json_decode($item->options) as $key => $value)
                                            <span class="badge bg-light text-dark">{{ $key }}: {{ $value }}</span>
                                        @endforeach
                                    @endif
                                </div>
                            </td>
                            <td class="text-center">
                                @if($order->status == 'delivered')
                                <span class="badge bg-success">Delivered</span>
                            @elseif($order->status == 'canceled')
                                <span class="badge bg-danger">Canceled</span>
                            @elseif($order->status == 'pending')
                                <span class="badge bg-primary">Pending</span>
                            @elseif($order->status == 'shipped')
                                <span class="badge bg-info">Shipped</span>
                            @else
                                <span class="badge bg-secondary">Ordered</span>
                            @endif
                            </td>
                            <td class="text-center">
                                <div class="list-icon-function view-icon">
                                    <a href="{{ route('shop.product.details',['product_slug'=>$item->product->slug]) }}"
                                       target="_blank"
                                       class="item eye" title="View Product">
                                        <i class="icon-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="divider"></div>
            <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">
                {{ $orderItems->links('pagination::bootstrap-5') }}
            </div>
        </div>

        <div class="wg-box mt-5">
            <h5>Shipping Address</h5>
            <div class="my-account__address-item col-md-6">
                <div class="my-account__address-item__detail">
                    <p><strong>Name:</strong> {{ $order->name }}</p>
                    <p><strong>Address:</strong> {{ $order->address }}</p>
                    <p><strong>Locality:</strong> {{ $order->locality }}</p>
                    <p><strong>City:</strong> {{ $order->city }}</p>
                    <p><strong>Country:</strong> {{ $order->country }}</p>
                    <p><strong>Landmark:</strong> {{ $order->landmark }}</p>
                    <p><strong>Zip Code:</strong> {{ $order->zip }}</p>
                    <p><strong>Mobile:</strong> {{ $order->phone }}</p>
                </div>
            </div>
        </div>

    <div class="wg-box mt-5">
    <h5>Transactions</h5>
    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <tbody>
                <tr>
                    <th>Subtotal</th>
                    <td>£{{ number_format($order->subtotal, 2) }}</td>
                    <th>Tax</th>
                    <td>£{{ number_format($order->tax, 2) }}</td>
                    <th>Discount</th>
                    <td>£{{ number_format($order->discount, 2) }}</td>
                </tr>
                <tr>
                    <th>Total</th>
                    <td>£{{ number_format($order->total, 2) }}</td>
                    <th>Payment Mode</th>
                    <td>{{ ucfirst($transaction->mode ?? 'N/A') }}</td>
                    <th>Status</th>
                    <td>
                        <div class="transaction-status">
                            @php
                                $orderStatus = strtolower($order->status ?? 'ordered');
                                $statusConfig = [
                                    'ordered' => ['class' => 'bg-warning', 'icon' => 'icon-clock', 'text' => 'Pending'],
                                    'delivered' => ['class' => 'bg-success', 'icon' => 'icon-check', 'text' => 'Delivered'],
                                    'canceled' => ['class' => 'bg-danger', 'icon' => 'icon-x', 'text' => 'Canceled'],
                                    'pending' => ['class' => 'bg-warning', 'icon' => 'icon-clock', 'text' => 'Pending'],
                                    'shipped' => ['class' => 'bg-info', 'icon' => 'icon-truck', 'text' => 'Shipped'],
                                    'default' => ['class' => 'bg-secondary', 'icon' => 'icon-help-circle', 'text' => ucfirst($orderStatus)]
                                ];

                                $config = $statusConfig[$orderStatus] ?? $statusConfig['default'];
                            @endphp

                            <i class="icon {{ $config['icon'] }}"></i>
                            <span class="badge {{ $config['class'] }}">
                                {{ $config['text'] }}
                            </span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>


        <div class="wg-box mt-5">
            <h5>Update Order Status</h5>
            <form action="{{ route('admin.order.status.update') }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="order_id" value="{{ $order->id }}"/>
                <div class="row">
                    <div class="col-md-3">
                       <div class="select">
                        <select name="order_status" id="order_status">
                            <option value="ordered"{{ $order->status == 'ordered' ? "selected":"" }}>Ordered</option>
                            <option value="delivered"{{ $order->status == 'delivered' ? "selected":"" }}>Delivered</option>
                            <option value="canceled"{{ $order->status == 'canceled' ? "selected":"" }}>Canceled</option>
                        </select>
                       </div>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary tf-button w208">Update Status</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

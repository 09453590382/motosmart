@extends('admin.layouts.admin')
@section('content')
    <div class="container">
        <div class="p-2 mt-3 d-flex justify-content-between align-items-center">
            <h4 class="fw-bold m-0">Recent Announcement</h4>
            <a href="{{ route('announcement.form')}}" class="btn btn-outline-success">Create announcement</a>
        </div>
        <div class="p-2 mt-2">
            <table class="table announcement">
                <thead>
                    <th class="text-center">Type</th>
                    <th class="text-center">Title</th>
                    <th class="text-center">Date Posted</th>
                </thead>
                <tbody>
                    @forelse ($announcements as $announcement)
                        <tr>
                            <td>{{ $announcement->title }}</td>
                            <td>{{ ucfirst($announcement->type) }}</td>
                            <td>{{ $announcement->product->name ?? ($announcement->discount->product->name ?? '-') }}</td>
                            <td>{{ $announcement->discount->title ?? '-' }}</td>
                            <td>{{ $announcement->created_at->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                <img src="{{asset('images/empty.gif')}}" alt="empty" width="200";>
                                <p class="form-text text-danger">No announcements found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <h1 class="mb-4">Admin Dashboard</h1>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="card text-white bg-primary mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Total Mentors</h5>
                            <h2>{{ $mentorsCount }}</h2>
                            <a href="{{ route('admin.mentors.index') }}" class="btn btn-light btn-sm">Manage Mentors</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card text-white bg-success mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Total Appointments</h5>
                            <h2>{{ $appointmentsCount }}</h2>
                            <a href="{{ route('admin.appointments.index') }}" class="btn btn-light btn-sm">View Appointments</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card text-white bg-warning mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Pending Appointments</h5>
                            <h2>{{ $pendingAppointments }}</h2>
                            <a href="{{ route('admin.appointments.index', ['status' => 'pending']) }}" class="btn btn-light btn-sm">View Pending</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <a href="{{ route('admin.mentors.create') }}" class="btn btn-primary">Add New Mentor</a>
                            <a href="{{ route('admin.services.index') }}" class="btn btn-info">Manage Services</a>
                            <a href="{{ route('admin.events.index') }}" class="btn btn-info">Manage Events</a>
                            <a href="{{ route('admin.activities.index') }}" class="btn btn-info">Manage Activities</a>
                            <a href="{{ route('admin.news.index') }}" class="btn btn-info">Manage News</a>
                            <a href="{{ route('admin.page-contents.index') }}" class="btn btn-secondary">Manage Page Content</a>
                            <a href="{{ route('landing') }}" class="btn btn-success" target="_blank">View Landing Page</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

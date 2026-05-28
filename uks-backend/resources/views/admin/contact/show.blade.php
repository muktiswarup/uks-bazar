@extends('admin.layouts.app')
@section('content')

<div class="app-content-wrapper pt-13 pb-13">
    <div class="container">
        <div class="page-header pb-7">
            <h2 class="fw-semibold fs-7">Message Details</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('contact-messages.index') }}">Contact Messages</a></li>
                    <li class="breadcrumb-item active">View Message</li>
                </ol>
            </nav>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="pure-card rounded-custom card-bg shadow-custom">
                    <div class="pure-card-header">
                        <h3 class="pure-card-title">Message Info</h3>
                    </div>
                    <div class="pure-card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th width="150">Name:</th>
                                <td>{{ $message->name }}</td>
                            </tr>
                            <tr>
                                <th>Email:</th>
                                <td>{{ $message->email }}</td>
                            </tr>
                            <tr>
                                <th>Subject:</th>
                                <td>{{ $message->subject }}</td>
                            </tr>
                            <tr>
                                <th>Date:</th>
                                <td>{{ $message->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Message:</th>
                                <td>
                                    <div class="bg-light p-3 rounded">
                                        {{ $message->message }}
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="pure-card rounded-custom card-bg shadow-custom">
                    <div class="pure-card-header">
                        <h3 class="pure-card-title">Reply</h3>
                    </div>
                    <div class="pure-card-body">
                        @if($message->status == 'replied')
                            <div class="alert alert-success">
                                <strong>Replied on:</strong> {{ $message->updated_at->format('d M Y, h:i A') }}
                                <hr>
                                <strong>Reply Content:</strong><br>
                                {{ $message->reply }}
                            </div>
                        @endif

                        <form action="{{ route('contact-messages.reply', $message->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Your Reply</label>
                                <textarea name="reply" rows="6" class="form-control" placeholder="Write your reply here..." required>{{ $message->reply }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                {{ $message->status == 'replied' ? 'Update & Resend Reply' : 'Send Reply' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.admin', ['title' => __('Story Control')])
@section('css')
    <style>
        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: #2196F3;
        }

        input:checked + .slider:before {
            transform: translateX(26px);
        }

        .control-card {
            max-width: 600px;
            margin: 50px auto;
        }

        .status-badge {
            font-size: 1rem;
            padding: 0.5rem 1.5rem;
        }
    </style>
@endsection
@section('breadcrumb')
    <h3>{{__('Story Control')}}</h3>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('admin.dashboard.index')}}"><i data-feather="home"></i></a></li>
        <li class="breadcrumb-item active">{{__('Story Control')}}</li>
    </ol>
@endsection
@section('content')

    <div class="col-sm-12">
        <div class="card control-card">
            <div class="card-header">
                <h5>{{__('Story Feature Control')}}</h5>
            </div>
            <div class="card-body text-center">
                <div class="mb-4">
                    <i data-feather="stop-circle" style="width: 64px; height: 64px; color: #2196F3;"></i>
                </div>
                
                <h6 class="mb-3">{{__('Enable or Disable Story Feature')}}</h6>
                
                <div class="mb-4">
                    <span class="badge status-badge {{ $setting->value == '1' ? 'badge-success' : 'badge-secondary' }}" id="statusBadge">
                        {{ $setting->value == '1' ? __('Enabled') : __('Disabled') }}
                    </span>
                </div>

                <div class="d-flex justify-content-center align-items-center">
                    <span class="mr-3 font-weight-bold">{{__('Story Feature')}}</span>
                    <label class="switch">
                        <input type="checkbox" id="storyToggle" {{ $setting->value == '1' ? 'checked' : '' }}>
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="mt-4">
                    <small class="text-muted">
                        {{__('When enabled, users can create and view stories. When disabled, story features will be hidden from the app.')}}
                    </small>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    @include('admin.includes.alerts.message')
    
    <script>
        $(document).ready(function() {
            const toggle = document.getElementById('storyToggle');
            const statusBadge = document.getElementById('statusBadge');

            toggle.addEventListener('change', function() {
                const isChecked = this.checked;
                const statusText = isChecked ? '{{__("Enabled")}}' : '{{__("Disabled")}}';
                const actionText = isChecked ? '{{__("enable")}}' : '{{__("disable")}}';

                // Show confirmation dialog
                if (confirm('{{__("Are you sure you want to")}} ' + actionText + ' {{__("the story feature?")}}')) {
                    // Send AJAX request using jQuery
                    $.ajax({
                        url: '{{route('admin.settings.toggleStoryStatus')}}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            status: isChecked
                        },
                        success: function(data) {
                            if (data.success) {
                                // Update badge
                                statusBadge.textContent = statusText;
                                statusBadge.className = 'badge status-badge ' + (isChecked ? 'badge-success' : 'badge-secondary');

                                // Show success notification
                                $.notify({
                                    message: data.message
                                }, {
                                    type: 'success',
                                    allow_dismiss: true,
                                    timer: 1000,
                                    delay: 1000
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Error:', error);
                            // Revert toggle if error
                            toggle.checked = !isChecked;
                            
                            $.notify({
                                message: '{{__("Something went wrong. Please try again.")}}'
                            }, {
                                type: 'danger',
                                allow_dismiss: true,
                                timer: 2000,
                                delay: 1000
                            });
                        }
                    });
                } else {
                    // Revert toggle if cancelled
                    toggle.checked = !isChecked;
                }
            });
        });
    </script>
@endsection

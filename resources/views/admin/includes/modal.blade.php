<!-- Modal -->
<div class="modal fade" id="{{$modalID}}" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form id="{{isset($modalFormId) ? $modalFormId : ''}}" class="modal-content action_form" method="post" action="{{ isset($modalRoute) ? $modalRoute : '' }}" enctype="multipart/form-data">
            @csrf
            {{ isset($modalMethodPutOrDelete) ? $modalMethodPutOrDelete : ''}}
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{$modalTitle}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                {{$modalContent}}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-dark btn-sm" data-dismiss="modal">{{__('Close')}} <i class="fa fa-times"></i></button>
                @if(isset($modalMethodPutOrDelete) || isset($modalRoute) || isset($modalButton))
                <button type="submit" class="btn btn-primary btn-sm">
                    {{isset($modalButton) ? $modalButton : __('Save') }} <i class="fa fa-check"></i>
                </button>
                @endif
            </div>
        </form>
    </div>
</div>

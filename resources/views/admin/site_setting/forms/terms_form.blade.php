{!! APFrmErrHelp::showErrorsNotice($errors) !!}
@include('flash::message')
<div class="form-body">
    <div class="form-group {!! APFrmErrHelp::hasError($errors, 'terms') !!}">
        {!! Form::label('terms', 'Terms & Conditions', ['class' => 'bold']) !!}                    
        {!! Form::textarea('terms', null, array('class'=>'form-control', 'id'=>'terms', 'placeholder'=>'Terms')) !!}
        {!! APFrmErrHelp::showErrors($errors, 'terms') !!}                                       
    </div>
</div>

@extends('emails.master')
@section('content')
<h3 style="color: #000; font-size: 20px;">Hello,</h3>
<p>We received the following contact information:<br>
    @foreach($form as $key => $value)
        @php if(in_array($key, ['actionRecaptcha','tokenRecaptcha'])) continue; @endphp
        <b>{{ SiteHelpers::slugToLabel($key) }}:</b> {{ $value }}<br>
    @endforeach
</p>
<p>There is also a copy of the message in the site administrator in case you need to review this information in the future.</p>
<p>Regards! <br><a href="{{ config('app.url') }}" style="text-decoration: none; color:#000;"><b>{{ config('dfsoft.cnf_appname') }}</b></a></p>
<br>
@endsection
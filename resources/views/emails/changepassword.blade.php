@extends('emails.master')
@section('content')
<h3 style="color: #000; font-size: 20px;">Hello {{ $name ?? '' }},</h3>
<p>We received a request to change your password.<br>
    If you did not request it, ignore this e-mail.</p>
<p>To continue with the process and register your new password go to <a href="{{ URL::to('user/reset', array($token)) }}" target="rocatileusa" style="text-decoration: none; color:#000;">change password</a>.</p>
<p>If you have problems to open the link, copy and paste it in your browser:<br>{{ URL::to('user/reset', array($token)) }}</p>
<p>Best Regards! <br><a href="{{ config('app.url') }}" style="text-decoration: none; color:#000;"><b>{{ config('dfsoft.cnf_appname') }}</b></a></p>
<br>
@endsection
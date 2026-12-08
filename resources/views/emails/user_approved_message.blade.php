@extends('admin.layouts.email_template')
@section('content')
<table border="0" cellpadding="0" cellspacing="0" style="width:100%;border-bottom:solid 1px #ccc;">
    <tr>
        <td style="padding:20px 24px;font-family:Helvetica,Arial,sans-serif;font-size:14px;line-height:22px;color:#333;">
            <p style="font-size:18px;color:#000;">Dear {{ $user->name }},</p>
            <p>Your candidate account on {{ $siteSetting->site_name }} has been approved. You can now sign in, complete your profile and apply for jobs.</p>
            <p><a href="{{ route('login') }}" style="color:#fff;background:#f25a55;padding:7px 10px;display:inline-block;text-decoration:none;">Sign in</a></p>
            <p>Thanks,<br>The {{ $siteSetting->site_name }} Team</p>
        </td>
    </tr>
</table>
@endsection

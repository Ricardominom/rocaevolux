<!DOCTYPE html>
<html lang="es-MX">
	<head>
		<meta charset="utf-8">
	</head>
	<body>
        <table cellspacing="0" cellpadding="0"  style="margin: 40px;" width="100%">
            <tr>
                <td style="padding: 20px; border: 0px none;"">
                    <table cellspacing="0" cellpadding="0" width="680" align="center" style="border: 15px solid #000;">
                        <tr>
                            <td style="padding: 20px; border-bottom: 1px solid #000; background-color: #000;">
                                <img src="{{ url('/img/logo.png') }}" alt="Logo Roca" width="80" height="auto" />
                            </td>
                        </tr>
                        <tr style="border: 0px none;">
                            <td style="color:#333; padding: 20px; border: 0px none; font-size: 16px;">
                                @yield('content')
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
	</body>
</html>
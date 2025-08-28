<!DOCTYPE html>
<html lang="es-MX">
	<head>
		<meta charset="utf-8">
	</head>
	<body>
        <table cellspacing="0" cellpadding="0"  style="margin: 40px;" width="100%">
            <tr>
                <td style="padding: 20px; border: 0px none;"">
                    <table cellspacing="0" cellpadding="0" width="600" align="center" style="border: 15px solid #86C9D4;">
                        <tr>
                            <td style="padding: 20px; text-align:center;">
                                <img src="{{ URL::to('/img/header_mail.jpg'); }}" alt="TribuMarket" width="600" height="350" />
                            </td>
                        </tr>
                        <tr style="border: 0px none;">
                            <td style="color:#14397F; padding: 20px; border: 0px none; font-size: 16px;">
                                <h3 style="color: #D70661; font-size: 20px;">Hola {{ $name }},</h3>
                                <p>Gracias por suscribirte a nuestro newsletter en <b style="color:#14397F;">Tribu Market</b>.<br>
                                    Para nosotros es muy importante tu opinión, recuerda siempre estamos abiertos a tus comentarios y sugerencias en <a href="mailto:hola@tribumarket.app">hola@tribumarket.app</a>
                                </p>
                                <p>En cualquier momento puedes cancelar tu suscripción entrando a <a href="{{ URL::to('user/activate', array($token)) }}" target="tribumarket" style="text-decoration: none; color:#D70661;">desuscribir</a>.</p>
                                <p>Si tienes problemas para abrir la liga cópiala y pegala en tu navegador:<br>{{ URL::to('user/reset', array($token)) }}</p>
                                <p>Es un gusto contar contigo en nuestra tribu! <br><a href="{{ config('app.url') }}" style="text-decoration: none; color:#14397F;"><b>{{ config('dfsoft.cnf_appname') }}</b></a></p>
                                <br>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
	</body>
</html>
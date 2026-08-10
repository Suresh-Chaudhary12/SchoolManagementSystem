<div style="max-width: 600px; margin: 0 auto; padding: 20px; font-family: Arial, Helvetica, sans-serif; background: #f3f4f6;">
    <!-- Main Card -->
    <table cellpadding="0" cellspacing="0" border="0" width="100%" style="background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <tr>
            <td style="padding: 0;">
                <!-- Header Section -->
                <table cellpadding="0" cellspacing="0" border="0" width="100%" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); padding: 30px 20px; text-align: center;">
                    <tr>
                        <td style="text-align: center;">
                            <div style="font-size: 48px; margin-bottom: 10px;">🎓</div>
                            <h1 style="color: #ffffff; font-size: 28px; font-weight: bold; margin: 0 0 6px 0; letter-spacing: -0.5px;">
                                Admission Approved!
                            </h1>
                            <p style="color: #c7d2fe; font-size: 15px; margin: 0;">Your journey begins here</p>
                        </td>
                    </tr>
                </table>

                <!-- Content Section -->
                <table cellpadding="0" cellspacing="0" border="0" width="100%" style="padding: 30px 20px;">
                    <!-- Greeting -->
                    <tr>
                        <td style="padding-bottom: 20px;">
                            <h2 style="font-size: 24px; font-weight: 600; color: #1f2937; margin: 0;">
                                Hello <span style="color: #4f46e5;">{{ $name }}</span> 👋
                            </h2>
                        </td>
                    </tr>

                    <!-- Message -->
                    <tr>
                        <td style="padding-bottom: 20px;">
                            <table cellpadding="0" cellspacing="0" border="0" width="100%">
                                <tr>
                                    <td style="color: #4b5563; font-size: 15px; line-height: 1.7;">
                                        <p style="margin: 0 0 12px 0;">
                                            We are thrilled to inform you that your admission has been
                                            <strong style="color: #16a34a;">approved</strong>!
                                            Welcome to our academic community. We believe you'll have a great
                                            learning experience with us.
                                        </p>
                                        <p style="margin: 0;">
                                            To get started, please find your login credentials below:
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Credentials Box -->
                    <tr>
                        <td style="padding-bottom: 20px;">
                            <table cellpadding="0" cellspacing="0" border="0" width="100%" style="background: #f9fafb; border-left: 4px solid #4f46e5; border-radius: 0 6px 6px 0; padding: 16px 18px;">
                                <tr>
                                    <td style="padding-bottom: 10px;">
                                        <table cellpadding="0" cellspacing="0" border="0" width="100%">
                                            <tr>
                                                <td style="color: #374151; font-weight: 600; width: 80px; vertical-align: top;">📧 Email:</td>
                                                <td style="color: #1f2937; font-family: 'Courier New', monospace; font-size: 14px; word-break: break-all;">{{ $email }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <table cellpadding="0" cellspacing="0" border="0" width="100%">
                                            <tr>
                                                <td style="color: #374151; font-weight: 600; width: 80px; vertical-align: top;">🔑 Password:</td>
                                                <td style="color: #4f46e5; font-family: 'Courier New', monospace; font-size: 14px; font-weight: 600; letter-spacing: 1px; background: #e5e7eb; padding: 4px 12px; border-radius: 4px; display: inline-block;">{{ $password }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Security Note -->
                    <tr>
                        <td style="padding-bottom: 24px;">
                            <table cellpadding="0" cellspacing="0" border="0" width="100%" style="background: #fefce8; border: 1px solid #fde68a; border-radius: 8px; padding: 14px 16px;">
                                <tr>
                                    <td style="vertical-align: top; width: 32px;">
                                        <span style="font-size: 20px;">⚠️</span>
                                    </td>
                                    <td>
                                        <p style="font-size: 13px; color: #92400e; font-weight: 600; margin: 0 0 2px 0;">Important Security Note</p>
                                        <p style="font-size: 13px; color: #78350f; margin: 0;">For security reasons, we highly recommend changing your password after your first login.</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Divider -->
                    <tr>
                        <td style="padding-bottom: 24px;">
                            <hr style="border: none; border-top: 2px dashed #e5e7eb; margin: 0;">
                        </td>
                    </tr>

                    <!-- Login Button -->
                    <tr>
                        <td style="padding-bottom: 24px; text-align: center;">
                            <table cellpadding="0" cellspacing="0" border="0" width="100%">
                                <tr>
                                    <td style="text-align: center; padding-bottom: 12px;">
                                        <a href="{{ $loginUrl }}" style="display: inline-block; background: #4f46e5; color: #ffffff; padding: 12px 32px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                                            <span style="margin-right: 8px;">🔐</span> Login to Your Account
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="text-align: center; color: #6b7280; font-size: 13px;">
                                        <span>Or copy this link:</span>
                                        <a href="{{ $loginUrl }}" style="color: #4f46e5; text-decoration: none; font-weight: 500; display: block; word-break: break-all; margin-top: 4px;">
                                            {{ $loginUrl }}
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Divider -->
                    <tr>
                        <td style="padding-bottom: 24px;">
                            <hr style="border: none; border-top: 2px dashed #e5e7eb; margin: 0;">
                        </td>
                    </tr>

                    <!-- Next Steps -->
                    <tr>
                        <td style="padding-bottom: 8px;">
                            <table cellpadding="0" cellspacing="0" border="0" width="100%" style="background: #f0fdf4; border-left: 4px solid #22c55e; border-radius: 0 6px 6px 0; padding: 16px 18px;">
                                <tr>
                                    <td style="vertical-align: top; width: 32px;">
                                        <span style="font-size: 20px;">✅</span>
                                    </td>
                                    <td>
                                        <p style="color: #1f2937; font-weight: 600; margin: 0 0 8px 0;">Next Steps:</p>
                                        <ul style="margin: 0; padding-left: 20px; color: #4b5563; font-size: 14px; list-style: disc;">
                                            <li style="margin-bottom: 4px;">Complete your profile information</li>
                                            <li style="margin-bottom: 4px;">View your course schedule</li>
                                            <li style="margin-bottom: 4px;">Connect with fellow students</li>
                                            <li>Explore learning resources</li>
                                        </ul>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <!-- Footer Section -->
                <table cellpadding="0" cellspacing="0" border="0" width="100%" style="background: #f9fafb; padding: 20px; border-top: 1px solid #e5e7eb; text-align: center;">
                    <tr>
                        <td style="text-align: center;">
                            <p style="color: #6b7280; font-size: 13px; margin: 0 0 4px 0;">
                                © {{ date('Y') }} Your Institution Name. All rights reserved.
                            </p>
                            <p style="color: #6b7280; font-size: 13px; margin: 0 0 4px 0;">
                                Need help?
                                <a href="#" style="color: #4f46e5; text-decoration: none; font-weight: 500;">Contact Support</a>
                            </p>
                            <p style="color: #9ca3af; font-size: 11px; margin: 0;">
                                This is an automated message, please do not reply to this email.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Footer Note -->
    <table cellpadding="0" cellspacing="0" border="0" width="100%" style="margin-top: 16px;">
        <tr>
            <td style="text-align: center; color: #9ca3af; font-size: 11px;">
                <p style="margin: 0;">This email was sent to {{ $email }}</p>
            </td>
        </tr>
    </table>
</div>
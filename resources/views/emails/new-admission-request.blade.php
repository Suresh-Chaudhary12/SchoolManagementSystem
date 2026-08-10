<div style="max-width: 600px; margin: 0 auto; padding: 20px; font-family: Arial, Helvetica, sans-serif; background: #f4f7fc;">
    <!-- Main Container -->
    <table cellpadding="0" cellspacing="0" border="0" width="100%" style="background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <tr>
            <td style="padding: 0;">
                <!-- Header -->
                <table cellpadding="0" cellspacing="0" border="0" width="100%" style="background: linear-gradient(135deg, #2563eb 0%, #0891b2 100%); padding: 30px 20px; text-align: center;">
                    <tr>
                        <td style="text-align: center;">
                            <div style="font-size: 48px; margin-bottom: 10px;">📋</div>
                            <h1 style="color: #ffffff; font-size: 28px; font-weight: bold; margin: 0 0 8px 0; letter-spacing: -0.5px;">New Admission Request</h1>
                            <p style="color: #dbeafe; font-size: 16px; margin: 0;">A new student has submitted an admission request</p>
                            <div style="display: inline-block; background: rgba(255,255,255,0.2); padding: 6px 16px; border-radius: 20px; margin-top: 12px;">
                                <span style="color: #ffffff; font-size: 13px;">⏳ Pending Approval</span>
                            </div>
                        </td>
                    </tr>
                </table>

                <!-- Content -->
                <table cellpadding="0" cellspacing="0" border="0" width="100%" style="padding: 25px 20px;">
                    <!-- Quick Stats -->
                    <tr>
                        <td style="padding-bottom: 20px;">
                            <table cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: collapse;">
                                <tr>
                                    <td width="33%" style="padding: 0 4px;">
                                        <table cellpadding="0" cellspacing="0" border="0" width="100%" style="background: #eff6ff; border-radius: 8px; padding: 12px 8px; text-align: center; border: 1px solid #bfdbfe;">
                                            <tr>
                                                <td style="text-align: center;">
                                                    <div style="font-size: 24px; font-weight: bold; color: #2563eb;">1</div>
                                                    <p style="font-size: 10px; color: #1e40af; margin: 4px 0 0 0; text-transform: uppercase; font-weight: 600;">New Application</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td width="33%" style="padding: 0 4px;">
                                        <table cellpadding="0" cellspacing="0" border="0" width="100%" style="background: #f0fdf4; border-radius: 8px; padding: 12px 8px; text-align: center; border: 1px solid #bbf7d0;">
                                            <tr>
                                                <td style="text-align: center;">
                                                    <div style="font-size: 24px; font-weight: bold; color: #16a34a;">{{ $created_at->format('d') }}</div>
                                                    <p style="font-size: 10px; color: #166534; margin: 4px 0 0 0; text-transform: uppercase; font-weight: 600;">{{ $created_at->format('M Y') }}</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td width="33%" style="padding: 0 4px;">
                                        <table cellpadding="0" cellspacing="0" border="0" width="100%" style="background: #faf5ff; border-radius: 8px; padding: 12px 8px; text-align: center; border: 1px solid #e9d5ff;">
                                            <tr>
                                                <td style="text-align: center;">
                                                    <div style="font-size: 24px; font-weight: bold; color: #9333ea;">⏳</div>
                                                    <p style="font-size: 10px; color: #6b21a8; margin: 4px 0 0 0; text-transform: uppercase; font-weight: 600;">Awaiting Review</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Student Information -->
                    <tr>
                        <td style="padding-bottom: 20px;">
                            <table cellpadding="0" cellspacing="0" border="0" width="100%">
                                <tr>
                                    <td style="padding-bottom: 12px;">
                                        <div style="border-bottom: 2px solid #e5e7eb; padding-bottom: 8px;">
                                            <span style="font-size: 18px; font-weight: bold; color: #1f2937;">👤 Student Information</span>
                                            <span style="background: #dbeafe; color: #1e40af; padding: 2px 10px; border-radius: 12px; font-size: 11px; font-weight: 600; margin-left: 8px;">Personal Details</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <table cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: collapse;">
                                            <!-- Name -->
                                            <tr>
                                                <td style="padding: 8px 12px; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px 0 0 6px; width: 40%;">
                                                    <p style="font-size: 11px; color: #6b7280; margin: 0; text-transform: uppercase; font-weight: 600;">Full Name</p>
                                                </td>
                                                <td style="padding: 8px 12px; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 0 6px 6px 0; border-left: none;">
                                                    <p style="font-size: 16px; color: #1f2937; margin: 0; font-weight: 600;">{{ $name }}</p>
                                                </td>
                                            </tr>
                                            <!-- Email -->
                                            <tr>
                                                <td style="padding: 8px 12px; background: #f9fafb; border: 1px solid #e5e7eb; border-top: none; width: 40%;">
                                                    <p style="font-size: 11px; color: #6b7280; margin: 0; text-transform: uppercase; font-weight: 600;">Email Address</p>
                                                </td>
                                                <td style="padding: 8px 12px; background: #ffffff; border: 1px solid #e5e7eb; border-top: none; border-left: none;">
                                                    <p style="font-size: 14px; color: #1f2937; margin: 0;">{{ $email }}</p>
                                                </td>
                                            </tr>
                                            <!-- Gender -->
                                            <tr>
                                                <td style="padding: 8px 12px; background: #f9fafb; border: 1px solid #e5e7eb; border-top: none; width: 40%;">
                                                    <p style="font-size: 11px; color: #6b7280; margin: 0; text-transform: uppercase; font-weight: 600;">Gender</p>
                                                </td>
                                                <td style="padding: 8px 12px; background: #ffffff; border: 1px solid #e5e7eb; border-top: none; border-left: none;">
                                                    <p style="font-size: 14px; color: #1f2937; margin: 0; text-transform: capitalize;">{{ $gender }}</p>
                                                </td>
                                            </tr>
                                            <!-- DOB -->
                                            <tr>
                                                <td style="padding: 8px 12px; background: #f9fafb; border: 1px solid #e5e7eb; border-top: none; width: 40%;">
                                                    <p style="font-size: 11px; color: #6b7280; margin: 0; text-transform: uppercase; font-weight: 600;">Date of Birth</p>
                                                </td>
                                                <td style="padding: 8px 12px; background: #ffffff; border: 1px solid #e5e7eb; border-top: none; border-left: none;">
                                                    <p style="font-size: 14px; color: #1f2937; margin: 0;">{{ \Carbon\Carbon::parse($dob)->format('F j, Y') }}</p>
                                                </td>
                                            </tr>
                                            <!-- Address -->
                                            <tr>
                                                <td style="padding: 8px 12px; background: #f9fafb; border: 1px solid #e5e7eb; border-top: none; width: 40%;">
                                                    <p style="font-size: 11px; color: #6b7280; margin: 0; text-transform: uppercase; font-weight: 600;">Address</p>
                                                </td>
                                                <td style="padding: 8px 12px; background: #ffffff; border: 1px solid #e5e7eb; border-top: none; border-left: none;">
                                                    <p style="font-size: 14px; color: #1f2937; margin: 0;">{{ $address }}</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Guardian Information -->
                    <tr>
                        <td style="padding-bottom: 20px;">
                            <table cellpadding="0" cellspacing="0" border="0" width="100%">
                                <tr>
                                    <td style="padding-bottom: 12px;">
                                        <div style="border-bottom: 2px solid #e5e7eb; padding-bottom: 8px;">
                                            <span style="font-size: 18px; font-weight: bold; color: #1f2937;">👨‍👩‍👧 Guardian Information</span>
                                            <span style="background: #dcfce7; color: #166534; padding: 2px 10px; border-radius: 12px; font-size: 11px; font-weight: 600; margin-left: 8px;">Parent/Guardian</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <table cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: collapse;">
                                            <!-- Guardian Name -->
                                            <tr>
                                                <td style="padding: 8px 12px; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px 0 0 6px; width: 40%;">
                                                    <p style="font-size: 11px; color: #6b7280; margin: 0; text-transform: uppercase; font-weight: 600;">Guardian Name</p>
                                                </td>
                                                <td style="padding: 8px 12px; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 0 6px 6px 0; border-left: none;">
                                                    <p style="font-size: 16px; color: #1f2937; margin: 0; font-weight: 600;">{{ $guardian_name }}</p>
                                                </td>
                                            </tr>
                                            <!-- Guardian Contact -->
                                            <tr>
                                                <td style="padding: 8px 12px; background: #f9fafb; border: 1px solid #e5e7eb; border-top: none; width: 40%;">
                                                    <p style="font-size: 11px; color: #6b7280; margin: 0; text-transform: uppercase; font-weight: 600;">Contact Number</p>
                                                </td>
                                                <td style="padding: 8px 12px; background: #ffffff; border: 1px solid #e5e7eb; border-top: none; border-left: none;">
                                                    <p style="font-size: 14px; color: #1f2937; margin: 0;">{{ $guardian_contact }}</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Submission Info & Status -->
                    <tr>
                        <td style="padding-bottom: 20px;">
                            <table cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: collapse;">
                                <tr>
                                    <td width="50%" style="padding-right: 4px;">
                                        <table cellpadding="0" cellspacing="0" border="0" width="100%" style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 12px;">
                                            <tr>
                                                <td>
                                                    <div style="font-size: 20px; margin-bottom: 4px;">📅</div>
                                                    <p style="font-size: 10px; color: #6b7280; margin: 0; text-transform: uppercase; font-weight: 600;">Submitted On</p>
                                                    <p style="font-size: 14px; color: #1f2937; margin: 4px 0 0 0; font-weight: 600;">{{ $created_at->format('F j, Y') }}</p>
                                                    <p style="font-size: 12px; color: #6b7280; margin: 2px 0 0 0;">at {{ $created_at->format('g:i A') }}</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td width="50%" style="padding-left: 4px;">
                                        <table cellpadding="0" cellspacing="0" border="0" width="100%" style="background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 12px;">
                                            <tr>
                                                <td>
                                                    <div style="font-size: 20px; margin-bottom: 4px;">⏳</div>
                                                    <p style="font-size: 10px; color: #6b7280; margin: 0; text-transform: uppercase; font-weight: 600;">Current Status</p>
                                                    <p style="font-size: 14px; color: #d97706; margin: 4px 0 0 0; font-weight: 600;">Pending Approval</p>
                                                    <p style="font-size: 12px; color: #6b7280; margin: 2px 0 0 0;">Awaiting admin review</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Action Button -->
                    <tr>
                        <td style="padding-top: 10px;">
                            <table cellpadding="0" cellspacing="0" border="0" width="100%">
                                <tr>
                                    <td style="background: #2563eb; border-radius: 8px; text-align: center; padding: 12px 20px;">
                                        <a href="{{ route('filament.admin.resources.admission-requests.index') }}" style="color: #ffffff; text-decoration: none; font-size: 16px; font-weight: 600; display: block; letter-spacing: 0.5px;">
                                            📋 Review Application
                                        </a>
                                    </td>
                                </tr>
                            </table>
                            <p style="text-align: center; font-size: 11px; color: #6b7280; margin: 16px 0 0 0; padding-top: 12px; border-top: 1px solid #e5e7eb;">
                                This is an automated notification for new admission requests.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</div>

    <div style="background: linear-gradient(145deg, #0f172a 0%, #1e293b 100%);
                font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
                padding: 40px 20px;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;">

        <!-- main card -->
        <div style="max-width: 600px;
                    width: 100%;
                    background: rgba(255,255,255,0.04);
                    backdrop-filter: blur(12px);
                    -webkit-backdrop-filter: blur(12px);
                    border: 1px solid rgba(255,255,255,0.08);
                    border-radius: 48px;
                    padding: 40px 35px;
                    box-shadow: 0 30px 60px -20px rgba(0,0,0,0.8),
                                0 0 0 1px rgba(255,255,255,0.03) inset;
                    transition: all 0.2s ease;">

            <!-- header with icon -->
            <div style="text-align: center; margin-bottom: 28px;">
                <div style="font-size: 58px; line-height: 1; margin-bottom: 6px; filter: drop-shadow(0 8px 12px rgba(0,0,0,0.3));">🏫</div>
                <h1 style="color: #ffffff;
                           font-size: 28px;
                           font-weight: 700;
                           margin: 10px 0 0 0;
                           letter-spacing: -0.3px;
                           background: linear-gradient(to right, #f0f9ff, #b6d4fe);
                           -webkit-background-clip: text;
                           -webkit-text-fill-color: transparent;
                           background-clip: text;">
                    Welcome to School Management
                </h1>
                <p style="color: #b9d0f0; font-size: 15px; margin: 6px 0 0 0; font-weight: 400; letter-spacing: 0.2px;">
                    Your school has been successfully registered by the Super Administrator.
                </p>
                <div style="display: inline-block;
                            background: rgba(34, 197, 94, 0.18);
                            backdrop-filter: blur(4px);
                            padding: 6px 20px;
                            border-radius: 40px;
                            margin-top: 16px;
                            border: 1px solid rgba(34, 197, 94, 0.25);">
                    <span style="color: #b4f0c8; font-size: 13px; font-weight: 500; letter-spacing: 0.3px;">
                        ✅ School Registration Completed
                    </span>
                </div>
            </div>

            <!-- school information block -->
            <div style="background: rgba(255,255,255,0.03);
                        border-radius: 28px;
                        padding: 22px 24px;
                        margin-bottom: 28px;
                        border: 1px solid rgba(255,255,255,0.05);
                        backdrop-filter: blur(4px);">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 14px;">
                    <span style="font-size: 22px;">🏛️</span>
                    <strong style="color: #e2edff; font-size: 17px; font-weight: 600; letter-spacing: -0.2px;">School Information</strong>
                </div>
                <div style="display: grid; grid-template-columns: 90px 1fr; gap: 6px 12px; color: #cbddf5; font-size: 15px;">
                    <span style="color: #94a9c9;">School Name</span>
                    <span style="color: #ffffff; font-weight: 500;">{{ $schoolName }}</span>
                    <span style="color: #94a9c9;">School Email</span>
                    <span style="color: #ffffff; font-weight: 500;">{{ $schoolEmail }}</span>
                </div>
            </div>

            <!-- admin account block -->
            <div style="background: rgba(255,255,255,0.03);
                        border-radius: 28px;
                        padding: 22px 24px;
                        margin-bottom: 28px;
                        border: 1px solid rgba(255,255,255,0.05);">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                    <span style="font-size: 22px;">👤</span>
                    <strong style="color: #e2edff; font-size: 17px; font-weight: 600;">School Administrator Account</strong>
                </div>
                <p style="color: #b9d0f0; font-size: 14px; margin: 0 0 16px 0; line-height: 1.5;">
                    Your School Administrator account has been created successfully. You can now access your school's administration portal using the credentials below.
                </p>
                <div style="display: grid; grid-template-columns: 110px 1fr; gap: 6px 12px; color: #cbddf5; font-size: 15px;">
                    <span style="color: #94a9c9;">Admin Email</span>
                    <span style="color: #ffffff; font-weight: 500;">{{ $schoolEmail }}</span>
                    <span style="color: #94a9c9;">Temporary Password</span>
                    <span style="color: #fbbf24; font-weight: 600; letter-spacing: 0.3px; background: rgba(251,191,36,0.08); padding: 0 8px; border-radius: 12px;">{{ $schoolPassword }}</span>
                    <span style="color: #94a9c9;">Login URL</span>
                    <span style="word-break: break-all;">
                        <a href="{{ $loginUrl }}" style="color: #7bb3ff; text-decoration: none; font-weight: 500; border-bottom: 1px dotted rgba(123,179,255,0.3);">{{ $loginUrl }}</a>
                    </span>
                </div>
            </div>

            <!-- security notice -->
            <div style="background: rgba(251, 191, 36, 0.06);
                        border-radius: 24px;
                        padding: 18px 22px;
                        margin-bottom: 28px;
                        border-left: 4px solid #fbbf24;
                        backdrop-filter: blur(4px);">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                    <span style="font-size: 20px;">🔐</span>
                    <strong style="color: #fde68a; font-size: 16px; font-weight: 600;">Important Security Notice</strong>
                </div>
                <p style="color: #d6dff5; font-size: 14px; margin: 6px 0 0 0; line-height: 1.5;">
                    For security reasons, please log in using the temporary password and change it immediately after your first login.
                </p>
            </div>

            <!-- next steps -->
            <div style="background: rgba(0, 180, 216, 0.05);
                        border-radius: 24px;
                        padding: 18px 22px;
                        margin-bottom: 32px;
                        border: 1px solid rgba(0, 180, 216, 0.08);">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                    <span style="font-size: 20px;">📋</span>
                    <strong style="color: #a6d4fa; font-size: 16px; font-weight: 600;">Next Steps</strong>
                </div>
                <ul style="margin: 6px 0 0 0; padding-left: 20px; color: #cbddf5; font-size: 14px; line-height: 1.8; list-style-type: '▹ ';">
                    <li style="padding-left: 6px;">Log in to the School Management System.</li>
                    <li style="padding-left: 6px;">Change your temporary password.</li>
                    <li style="padding-left: 6px;">Update your school profile.</li>
                    <li style="padding-left: 6px;">Add teachers, classes, subjects, academic years and students.</li>
                    <li style="padding-left: 6px;">Start managing your school.</li>
                </ul>
            </div>

            <!-- login button -->
            <div style="text-align: center; margin-bottom: 30px;">
                <a href="{{ $loginUrl }}" style="display: inline-block;
                                                background: linear-gradient(135deg, #3b82f6, #2563eb);
                                                color: white;
                                                font-weight: 600;
                                                font-size: 17px;
                                                padding: 16px 44px;
                                                border-radius: 60px;
                                                text-decoration: none;
                                                box-shadow: 0 12px 28px -8px rgba(37, 99, 235, 0.4);
                                                border: 1px solid rgba(255,255,255,0.12);
                                                transition: all 0.15s ease;
                                                letter-spacing: 0.3px;">
                    🚀  Login to School Portal
                </a>
            </div>

            <!-- footer -->
            <div style="text-align: center; border-top: 1px solid rgba(255,255,255,0.04); padding-top: 24px;">
                <p style="color: #879fc7; font-size: 13px; margin: 0; line-height: 1.6;">
                    Thank you for choosing our School Management System.
                    <br>
                    If you have any questions or require assistance, please contact the Super Administrator.
                    <br><br>
                    <span style="color: #6a86b0;">We wish you great success in managing your school.</span>
                </p>
                <div style="margin-top: 14px; display: flex; justify-content: center; gap: 24px; font-size: 13px; color: #4a658a;">
                    <span>© 2026 School Management</span>
                    <span>•</span>
                    <span>support@schoolapp.com</span>
                </div>
            </div>
        </div>
    </div>


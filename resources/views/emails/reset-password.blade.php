<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        {{ $school?->name ?? config('app.name') }} - Reset Password
    </title>

    @vite(['resources/css/app.css'])
</head>

<body class="m-0 bg-gray-100 font-sans text-gray-700">

    <div class="w-full bg-gray-100 px-4 py-10">

        <!-- Main Container -->
        <div class="mx-auto w-full max-w-2xl overflow-hidden rounded-xl bg-white shadow-lg">

            <!-- ===================================== -->
            <!-- HEADER -->
            <!-- ===================================== -->

            <div class="bg-gradient-to-br from-indigo-500 to-purple-700 px-8 py-10 text-center">

                <!-- School Logo -->
                @if (!empty($logoUrl))
                    <div class="mb-5 flex justify-center">
                        <div class="rounded-full border-2 border-white/20 bg-white/15 p-4">
                            <img
                                src="{{ $logoUrl }}"
                                alt="{{ $school?->name ?? 'School Logo' }}"
                                class="h-[70px] w-[70px] rounded-full bg-white object-contain p-1"
                            >
                        </div>
                    </div>
                @endif

                <!-- School Name -->
                <h1 class="m-0 text-2xl font-bold tracking-wide text-white">
                    {{ $school?->name ?? config('app.name') }}
                </h1>

                <p class="mt-2 text-sm font-light text-white/85">
                    Secure your account with a new password
                </p>

            </div>

            <!-- ===================================== -->
            <!-- BODY -->
            <!-- ===================================== -->

            <div class="px-8 py-10">

                <!-- Heading -->
                <h2 class="mb-6 text-2xl font-bold text-gray-900">
                    Reset Your Password
                </h2>

                <!-- Greeting -->
                <p class="mb-3 text-base leading-7 text-gray-700">
                    Hello
                    <strong class="text-gray-900">
                        {{ $name ?? $user->name ?? 'User' }}
                    </strong>,
                </p>

                <!-- Description -->
                <p class="mb-5 text-[15px] leading-7 text-gray-600">
                    We received a request to reset the password
                    associated with your account.
                </p>

                <p class="mb-7 text-[15px] leading-7 text-gray-600">
                    Click the button below to create a new password
                    and regain access to your account.
                </p>

                <!-- ===================================== -->
                <!-- RESET BUTTON -->
                <!-- ===================================== -->

                <div class="my-8 text-center">
                    <a
                        href="{{ $resetUrl }}"
                        class="inline-block rounded-lg bg-gradient-to-r from-indigo-500 to-purple-700 px-10 py-3.5 text-base font-semibold text-white no-underline shadow-md hover:shadow-lg transition-all duration-300"
                        style="transition: all 0.3s ease;"
                    >
                        Reset Password
                    </a>
                </div>

                <!-- ===================================== -->
                <!-- ALTERNATIVE LINK -->
                <!-- ===================================== -->

                <div class="my-6 rounded-lg bg-gray-50 p-5">
                    <p class="mb-2 text-xs font-semibold text-gray-500">
                        Or copy this link into your browser:
                    </p>
                    <div class="break-all rounded-md bg-gray-100 p-3 font-mono text-xs text-gray-600">
                        {{ $resetUrl }}
                    </div>
                </div>

                <!-- ===================================== -->
                <!-- EXPIRATION -->
                <!-- ===================================== -->

                <div class="my-6 rounded-md border-l-4 border-blue-500 bg-blue-50 px-5 py-4">
                    <div class="flex items-start gap-3">
                        <span class="text-lg">⏰</span>
                        <p class="m-0 text-sm leading-6 text-blue-800">
                            <strong>Time-Sensitive:</strong>
                            This password reset link will expire in
                            <strong>
                                {{ $expirationMinutes ?? 60 }} minutes
                            </strong>
                            for your security.
                        </p>
                    </div>
                </div>

                <!-- ===================================== -->
                <!-- SECURITY NOTICE -->
                <!-- ===================================== -->

                <div class="my-6 rounded-md border-l-4 border-red-400 bg-red-50 px-5 py-4">
                    <div class="flex items-start gap-3">
                        <span class="text-lg">🔒</span>
                        <p class="m-0 text-sm leading-6 text-red-800">
                            <strong>Security Notice:</strong>
                            If you did not request a password reset,
                            you can safely ignore this email.
                            Your password will remain unchanged.
                        </p>
                    </div>
                </div>

                <!-- Help -->
                <p class="mt-7 text-center text-sm leading-6 text-gray-500">
                    If you need assistance, please contact your
                    school administrator.
                </p>

            </div>

            <!-- ===================================== -->
            <!-- FOOTER -->
            <!-- ===================================== -->

            <div class="border-t border-gray-200 bg-gray-50 px-8 py-8 text-center">

                <p class="mb-2 text-sm font-semibold text-gray-600">
                    {{ $school?->name ?? config('app.name') }}
                </p>

                @if (!empty($school?->address))
                    <p class="mb-3 text-xs text-gray-400">
                        {{ $school->address }}
                    </p>
                @endif

                @if (!empty($school?->phone) || !empty($school?->email))
                    <p class="mb-3 text-xs text-gray-400">
                        @if (!empty($school?->phone))
                            📞 {{ $school->phone }}
                        @endif

                        @if (!empty($school?->phone) && !empty($school?->email))
                            <span class="mx-2">|</span>
                        @endif

                        @if (!empty($school?->email))
                            ✉️ {{ $school->email }}
                        @endif
                    </p>
                @endif

                <p class="text-xs text-gray-400">
                    &copy; {{ date('Y') }}
                    {{ $school?->name ?? config('app.name') }}.
                    All rights reserved.
                </p>

                <p class="mt-2 text-[11px] text-gray-400">
                    This is an automated message.
                    Please do not reply to this email.
                </p>

            </div>

        </div>

        <!-- Additional Information -->
        <div class="mx-auto mt-6 max-w-2xl text-center">
            <p class="text-xs text-gray-400">
                This email was sent to {{ $user->email ?? 'your email' }}
            </p>
        </div>

    </div>

</body>

</html>
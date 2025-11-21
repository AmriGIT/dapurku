<?php

namespace App\Services;

use App\DTO\UserDTO;
use App\Helpers\ApiResponse;
use App\Mail\VerificationCodeMail;
use App\Models\Dapur;
use App\Models\Role;
use App\Models\RoleSubtype;
use App\Models\SupplierCompanyDetail;
use App\Models\User;
use App\Models\UserVerificationCode;
use App\Rules\RequiredIfRoleDapur;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class RegisterService
{
    public function register(array $data): array
    {
        return DB::transaction(function () use ($data) {

            // VALIDATION
            $validated = validator($data, [
                'name'     => 'required|string|max:100',
                'email'    => 'required|email|unique:users,email',
                'phone'    => 'required|string|max:20',
                'password' => 'required|string|min:6|confirmed',

                'roles'    => 'required|array|min:1',

                'subtypes'        => 'required|array',
                'subtypes.type'   => 'required|string|in:personal,corporate,kepala_dapur',


                'subtypes.nib'    => 'required_if:subtypes.type,corporate|string|max:100|unique:supplier_company_details,nib',
                'subtypes.nomor_register' => 'required_if:subtypes.type,kepala_dapur,dapur|string|max:100|nullable|unique:dapurs,nomor_register',
                'subtypes.lokasi' => 'required_if:subtypes.type,kepala_dapur,dapur|string|max:255|nullable',
                'subtypes.kepala_dapur' => 'required_if:subtypes.type,kepala_dapur,dapur|string|max:100|nullable',
                'subtypes.nik' => 'required_if:subtypes.type,kepala_dapur,dapur|string|max:100|nullable|unique:dapurs,nik',
                'subtypes.alamat' => 'required_if:subtypes.type,kepala_dapur,dapur|string|max:255|nullable',

                'subtypes.foto' => [
                    'required_if:subtypes.type,kepala_dapur',
                    'file',
                    'image',
                    'mimes:jpeg,png,jpg',
                    'max:2048', // 2MB
                ],
                'subtypes.foto_ktp' => [
                    'required_if:subtypes.type,kepala_dapur',
                    'file',
                    'image',
                    'mimes:jpeg,png,jpg',
                    'max:2048', // 2MB
                ],
                'subtypes.foto_dapur' => [
                    'required_if:subtypes.type,kepala_dapur',
                    'file',
                    'image',
                    'mimes:jpeg,png,jpg',
                    'max:2048', // 2MB
                ],


            ])->validate();



            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => Hash::make($validated['password']),
                'phone'    => $validated['phone'],
            ]);


            // ASSIGN ROLE
            $roleName = $validated['roles'][0];
            $role = Role::where('name', $roleName)->firstOrFail();
            $user->roles()->attach($role->id);


            // ASSIGN SUBTYPE
            $subtypeName = $validated['subtypes']['type'];

            $roleSubtype = RoleSubtype::where('role_id', $role->id)
                ->where('subtype', $subtypeName)
                ->firstOrFail();

            $user->roleSubtypes()->attach($roleSubtype->id);


            // STORE CORPORATE DETAIL
            if ($roleName === 'supplier' && $subtypeName === 'corporate') {
                SupplierCompanyDetail::create([
                    'user_id'      => $user->id,
                    'company_name' => $validated['name'],
                    'nib'          => $validated['subtypes']['nib'],
                ]);
            } else if ($roleName === 'dapur' && in_array($subtypeName, ['kepala_dapur', 'gudang', 'admin_dapur'])) {
                $fotoSelfi = null;
                $fotoKtp = null;
                $fotoDapur = null;

                // Handle Foto Upload
                if (isset($data['subtypes']['foto']) && $data['subtypes']['foto'] instanceof \Illuminate\Http\UploadedFile) {
                    $file = $data['subtypes']['foto'];
                    $fotoSelfi = 'selfi-' . $user->id . '-' . time() . '.' . $file->getClientOriginalExtension();
                    $file->storeAs('public/dapur/'.$validated['email'], $fotoSelfi);
                }

                if (isset($data['subtypes']['foto_ktp']) && $data['subtypes']['foto_ktp'] instanceof \Illuminate\Http\UploadedFile) {
                    $file = $data['subtypes']['foto_ktp'];
                    $fotoKtp = 'ktp-' . $user->id . '-' . time() . '.' . $file->getClientOriginalExtension();
                    $file->storeAs('public/dapur/'.$validated['email'], $fotoKtp);
                }
                if (isset($data['subtypes']['foto_dapur']) && $data['subtypes']['foto_dapur'] instanceof \Illuminate\Http\UploadedFile) {
                    $file = $data['subtypes']['foto_dapur'];
                    $fotoDapur = 'dapur-' . $user->id . '-' . time() . '.' . $file->getClientOriginalExtension();
                    $file->storeAs('public/dapur/'.$validated['email'], $fotoDapur);
                }
                

                Dapur::create([
                    'user_id'        => $user->id,
                    'nomor_register' => $validated['subtypes']['nomor_register'],
                    'lokasi'         => $validated['subtypes']['lokasi'],
                    'kepala_dapur'   => $validated['subtypes']['kepala_dapur'],
                    'foto'           => $fotoSelfi,
                    'nik'            => $validated['subtypes']['nik'],
                    'alamat'         => $validated['subtypes']['alamat'],
                    'foto_ktp'       => $fotoKtp,
                    'foto_dapur'     => $fotoDapur,
                ]);
            }


            // SEND VERIFICATION CODE
            $code = rand(100000, 999999);

            UserVerificationCode::create([
                'user_id'    => $user->id,
                'code'       => $code,
                'expires_at' => now()->addMinutes(15),
            ]);

            Mail::to($user->email)->send(new VerificationCodeMail($code));

            return (new UserDTO($user))->toArray();
        });
    }


    public function resendVerificationCode(array $data)
    {
        $validated = validator($data, [
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.exists' => 'Email is not registered.',
        ])->validate();


        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return ApiResponse::error('Email not found', null, 404);
        }

        if ($user->is_verified) {
            return ApiResponse::error('Email is already verified', null, 400);
        }

        $lastCode = $user->verificationCodes()
            ->latest()
            ->first();

        if ($lastCode && $lastCode->created_at->diffInSeconds(now()) < 30) {
            return ApiResponse::error('Please wait before requesting another code', null, 429);
        }

        $code = rand(100000, 999999);

        UserVerificationCode::create([
            'user_id'    => $user->id,
            'code'       => $code,
            'expires_at' => now()->addMinutes(15),
        ]);

        Mail::to($user->email)->send(new VerificationCodeMail($code));

        return ApiResponse::success(null, 'Verification code resent successfully');
    }

    public function verifyEmail(array $data)
    {
        $validator = validator($data, [
            'email' => 'required|email',
            'code'  => 'required|string',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $validated = $validator->validated();

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return ApiResponse::error('Email not found', null, 404);
        }

        $verification = $user->verificationCodes()
            ->where('code', $validated['code'])
            ->whereNull('verified_at')
            ->latest()
            ->first();

        if (!$verification) {
            return ApiResponse::error('Invalid verification code', null, 400);
        }

        if ($verification->expires_at < now()) {
            return ApiResponse::error('Verification code expired', null, 410);
        }

        $verification->update(['verified_at' => now()]);
        $user->update([
            'email_verified_at' => now(),
            'is_verified'       => true,
        ]);

        return ApiResponse::success($user, 'Email verified successfully');
    }
}

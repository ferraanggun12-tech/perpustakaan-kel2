<label>Nama</label>
<input type="text" name="nama" value="{{ old('nama', $pengguna?->nama) }}">
@error('nama')<div class="error">{{ $message }}</div>@enderror

<label>Email</label>
<input type="email" name="email" value="{{ old('email', $pengguna?->email) }}">
@error('email')<div class="error">{{ $message }}</div>@enderror

<label>NIM (khusus anggota, boleh kosong)</label>
<input type="text" name="nim" value="{{ old('nim', $pengguna?->nim) }}">
@error('nim')<div class="error">{{ $message }}</div>@enderror


<label>Nomor Telepon</label>
<input
    type="text"
    name="nomor_telepon"
    value="{{ old('nomor_telepon', $pengguna?->nomor_telepon) }}"
    placeholder="Masukkan nomor telepon"
>
@error('nomor_telepon')
    <div class="error">{{ $message }}</div>
@enderror

<label>Alamat</label>
<textarea
    name="alamat"
    rows="3"
    placeholder="Masukkan alamat lengkap"
>{{ old('alamat', $pengguna?->alamat) }}</textarea>
@error('alamat')
    <div class="error">{{ $message }}</div>
@enderror

<label>Peran</label>
<select name="peran">
    @foreach (['superadmin' => 'Super Admin', 'admin' => 'Admin', 'petugas' => 'Petugas Perpustakaan', 'pengguna' => 'Anggota'] as $nilai => $label)
        <option value="{{ $nilai }}" @selected(old('peran', $pengguna?->peran ?? 'pengguna') == $nilai)>{{ $label }}</option>
    @endforeach
</select>
@error('peran')<div class="error">{{ $message }}</div>@enderror

<label>Kata sandi {{ $pengguna ? '(kosongkan jika tidak diganti)' : '' }}</label>
<input type="password" name="kata_sandi">
@error('kata_sandi')<div class="error">{{ $message }}</div>@enderror

<label>Ulangi kata sandi</label>
<input type="password" name="kata_sandi_confirmation">

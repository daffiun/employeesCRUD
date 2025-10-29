<h2>Tambah Karyawan</h2>

<form action="{{ route('employees.store') }}" method="POST">
   @csrf

   <label for="nama_lengkap">Nama Lengkap</label>
   <input type="text" name="nama_lengkap" required><br>

   <label for="email">Email</label>
   <input type="email" name="email" required><br>

   <label for="tanggal_lahir">Tanggal Lahir</label>
   <input type="date" name="tanggal_lahir" required><br>

   <label for="alamat">Alamat</label>
   <input type="text" name="alamat" required><br>

   <label for="tanggal_masuk">Tanggal Masuk</label>
   <input type="date" name="tanggal_masuk" required><br>

   <label for="department_id">Department</label>
   <select name="department_id" required>
      <option value="">-- Pilih Department --</option>
      @foreach ($departments as $dept)
         <option value="{{ $dept->id }}">{{ $dept->nama_department }}</option>
      @endforeach
   </select><br>

   <label for="jabatan_id">Jabatan</label>
   <select name="jabatan_id" required>
      <option value="">-- Pilih Jabatan --</option>
      @foreach ($jabatans as $jab)
         <option value="{{ $jab->id }}">{{ $jab->nama_jabatan }}</option>
      @endforeach
   </select><br>

   <label for="status">Status</label>
   <select name="status" required>
      <option value="aktif">Aktif</option>
      <option value="nonaktif">Nonaktif</option>
   </select><br><br>

   <button type="submit">Simpan</button>
</form>

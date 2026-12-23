
<x-layouts.admin title="Manajemen Tipe Tiket">

    @if (session('success'))
        <div class="toast toast-bottom toast-center">
            <div class="alert alert-success">
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="toast toast-bottom toast-center">
            <div class="alert alert-error">
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="container mx-auto px-10 pt-5">
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="container mx-auto p-10">

        <div class="flex items-center mb-4">
            <h1 class="text-3xl font-semibold">
                Manajemen Tipe Tiket
            </h1>

            <button
                class="btn btn-primary ml-auto"
                onclick="add_modal.showModal()">
                Tambah Tipe Tiket
            </button>
        </div>

        <div class="overflow-x-auto rounded-box bg-white p-5 shadow-xs">

            <table class="table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th class="w-3/4">Nama Tipe Tiket</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($tipeTikets as $index => $tipeTiket)

                        <tr>
                            <th>{{ $index + 1 }}</th>

                            <td>
                                {{ $tipeTiket->nama }}
                            </td>

                            <td>
                                <button
                                    class="btn btn-sm btn-primary mr-2"
                                    onclick="openEditModal(this)"
                                    data-id="{{ $tipeTiket->id }}"
                                    data-nama="{{ $tipeTiket->nama }}">
                                    Edit
                                </button>

                                <button
                                    class="btn btn-sm bg-red-500 text-white"
                                    onclick="openDeleteModal(this)"
                                    data-id="{{ $tipeTiket->id }}"
                                    data-nama="{{ $tipeTiket->nama }}">
                                    Hapus
                                </button>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="text-center">
                                Belum ada tipe tiket tersedia.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    <!-- Modal Tambah Tipe Tiket -->

    <dialog id="add_modal" class="modal">

        <form
            method="POST"
            action="{{ route('admin.tipe-tikets.store') }}"
            class="modal-box">

            @csrf

            <h3 class="text-lg font-bold mb-4">
                Tambah Tipe Tiket
            </h3>

            <div class="form-control w-full mb-4">

                <label class="label mb-2">
                    <span class="label-text">
                        Nama Tipe Tiket
                    </span>
                </label>

                <input
                    type="text"
                    name="nama"
                    placeholder="Contoh: VIP, Early Bird"
                    class="input input-bordered w-full"
                    required>

            </div>

            <div class="modal-action">

                <button
                    class="btn btn-primary"
                    type="submit">
                    Simpan
                </button>

                <button
                    class="btn"
                    type="button"
                    onclick="add_modal.close()">
                    Batal
                </button>

            </div>

        </form>

    </dialog>


    <!-- Modal Edit Tipe Tiket -->

    <dialog id="edit_modal" class="modal">

        <form method="POST" class="modal-box">

            @csrf
            @method('PUT')

            <h3 class="text-lg font-bold mb-4">
                Edit Tipe Tiket
            </h3>

            <div class="form-control w-full mb-4">

                <label class="label mb-2">
                    <span class="label-text">
                        Nama Tipe Tiket
                    </span>
                </label>

                <input
                    type="text"
                    id="edit_tipe_name"
                    name="nama"
                    class="input input-bordered w-full"
                    required>

            </div>

            <div class="modal-action">

                <button
                    class="btn btn-primary"
                    type="submit">
                    Simpan Perubahan
                </button>

                <button
                    class="btn"
                    type="button"
                    onclick="edit_modal.close()">
                    Batal
                </button>

            </div>

        </form>

    </dialog>


    <!-- Modal Hapus Tipe Tiket -->

    <dialog id="delete_modal" class="modal">

        <form method="POST" class="modal-box">

            @csrf
            @method('DELETE')

            <h3 class="text-lg font-bold mb-4">
                Hapus Tipe Tiket
            </h3>

            <p>
                Apakah kamu yakin ingin menghapus tipe tiket
                <strong id="delete_tipe_name"></strong>?
            </p>

            <div class="modal-action">

                <button
                    class="btn bg-red-500 text-white"
                    type="submit">
                    Hapus
                </button>

                <button
                    class="btn"
                    type="button"
                    onclick="delete_modal.close()">
                    Batal
                </button>

            </div>

        </form>

    </dialog>


    <!-- JavaScript Modal -->

    <script>

        function openEditModal(button) {

            const id = button.dataset.id;
            const nama = button.dataset.nama;

            const form = document.querySelector('#edit_modal form');

            document.getElementById('edit_tipe_name').value = nama;

            form.action = `/admin/tipe-tikets/${id}`;

            edit_modal.showModal();

        }


        function openDeleteModal(button) {

            const id = button.dataset.id;
            const nama = button.dataset.nama;

            const form = document.querySelector('#delete_modal form');

            document.getElementById('delete_tipe_name').textContent = nama;

            form.action = `/admin/tipe-tikets/${id}`;

            delete_modal.showModal();

        }


        setTimeout(() => {

            document.querySelector('.toast')?.remove();

        }, 3000);

    </script>

</x-layouts.admin>

<?php
namespace App\Http\Controllers;
use App\Models\Post;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
class PostController extends Controller
{
    // Menampilkan daftar postingan, dengan data terbaru paling atas.
    public function index()
    {
        // Mengambil semua postingan dari tabel posts.
        $posts = Post::latest()->get();

        // Mengirim data postingan ke halaman Post/Index melalui Inertia.
        return Inertia::render('Post/Index', [
            'posts' => $posts
        ]);
    }

    // Menampilkan halaman form untuk menambah postingan baru.
    public function create()
    {
        return Inertia::render('Post/Create');
    }
    // Memvalidasi dan menyimpan postingan baru yang dikirim dari form.
    public function store(Request $request)
    {
        // Memastikan judul dan isi postingan wajib diisi.
        $request->validate([
            'title'   => 'required',
            'content' => 'required',
        ]);
        // Menyimpan data postingan baru ke database.
        $post = Post::create([
            'title'     => $request->title,
            'content'   => $request->content
        ]);
        if($post) {
            // Kembali ke daftar postingan setelah data berhasil disimpan.
            return Redirect::route('posts.index')->with('message', 'Data Berhasil Disimpan!');
        }
    }

    // Menampilkan form edit beserta data postingan yang dipilih.
    public function edit(Post $post)
    {
        return Inertia::render('Post/Edit', [
            'post' => $post
        ]);
    }
    // Memvalidasi dan menyimpan perubahan pada postingan yang dipilih.
    public function update(Request $request, Post $post)
    {
        // Memastikan judul dan isi hasil edit tetap tidak kosong.
        $request->validate([
            'title'   => 'required',
            'content' => 'required',
        ]);
        // Memperbarui data postingan yang dipilih di database.
        $post->update([
            'title'     => $request->title,
            'content'   => $request->content
        ]);
        if($post) {
            // Kembali ke daftar postingan setelah data berhasil diperbarui.
            return Redirect::route('posts.index')->with('message', 'Data Berhasil Diupdate!');
        }
    }
    // Menghapus postingan berdasarkan ID yang dikirimkan.
    public function destroy($id)
    {
        // Mencari postingan berdasarkan ID.
        $post = Post::findOrfail($id);

        // Menghapus postingan dari database.
        $post->delete();
        if($post) {
            // Kembali ke daftar postingan setelah data berhasil dihapus.
            return Redirect::route('posts.index')->with('message', 'Data Berhasil Dihapus!');
        }
    }
}

@extends('layouts.app')

@section('title', 'FAQ')
@section('heading', 'FAQ')
@section('subheading', 'Kelola pertanyaan umum')

@section('content')
    <div class="page-head">
        <div>
            <h1>Pertanyaan umum</h1>
            <p>FAQ tampil di beranda untuk membantu pengunjung.</p>
        </div>
    </div>

    <div class="layout-split">
        <div class="card">
            <div class="card-head"><h3 style="margin:0">Daftar FAQ</h3><span class="badge">{{ $faqs->count() }}</span></div>
            <div class="card-body">
                @forelse ($faqs as $faq)
                    <details class="faq-item" style="margin-bottom:10px">
                        <summary>
                            {{ $faq->question }}
                            <span class="plus"><x-icon name="plus" :size="18" /></span>
                        </summary>
                        <div class="answer">
                            {{ $faq->answer }}
                            <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" data-confirm="Hapus FAQ ini?" class="mt-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--danger)">Hapus</button>
                            </form>
                        </div>
                    </details>
                @empty
                    <p class="small text-muted">Belum ada FAQ.</p>
                @endforelse
            </div>
        </div>

        <div class="card card-pad">
            <h3 style="margin-bottom:4px">Tambah FAQ</h3>
            <p class="small text-muted">Jawab pertanyaan yang sering muncul.</p>
            <form method="POST" action="{{ route('admin.faqs.store') }}">
                @csrf
                <div class="field">
                    <label for="question">Pertanyaan</label>
                    <input type="text" id="question" name="question" value="{{ old('question') }}" required>
                </div>
                <div class="field">
                    <label for="answer">Jawaban</label>
                    <textarea id="answer" name="answer" required>{{ old('answer') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block"><x-icon name="plus" :size="16" /> Tambah</button>
            </form>
        </div>
    </div>
@endsection

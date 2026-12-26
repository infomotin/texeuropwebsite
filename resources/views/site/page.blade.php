@extends('layouts/site')

@section('title', $page->title)

@section('content')
    <!-- Page Banner Header -->
    <div
        style="position: relative; background: linear-gradient(135deg, #0C2340 0%, #1B6B6D 100%); display: flex; overflow: hidden; color: #ffffff; padding: 60px 0;">
        <div class="container">
            <h1 style="font-size: 38px; font-weight: 700; margin-bottom: 10px;color: #fff">{{ $page->title }}</h1>
            <div style="font-size: 13px; color: var(--text-muted);">
                <a href="/" style="color: #fff; text-decoration: underline;">{{ __t('breadcrumb.home', 'Home') }}</a> /
                <span style="color: #fff;">{{ $page->title }}</span>
            </div>
        </div>
    </div>


    <!-- Dynamic Layout Page Parser -->
    <section class="section">
        <div class="container" style="max-width: 900px;">
            <div class="page-builder-content">
                @if (empty($page->content_layout) || !is_array($page->content_layout))
                    <p style="color: var(--text-muted); text-align: center; padding: 50px 0;">
                        {{ __t('page.no_content', 'This page has no content blocks configured yet.') }}</p>
                @else
                    @foreach ($page->content_layout as $block)
                        @php
                            $type = $block['type'] ?? '';
                        @endphp
                        @if ($type === 'content_block')
                            <div class="pb-content-block">
                                @if (!empty($block['title']))
                                    <h2>{{ $block['title'] }}</h2>
                                @endif
                                <div>{!! $block['content'] !!}</div>
                            </div>
                        @elseif($type === 'box')
                            <div class="pb-box"
                                style="background-color: {{ $block['bg_color'] ?? 'var(--light-bg)' }}; color: {{ $block['text_color'] ?? 'var(--text-main)' }}; padding: {{ $block['padding'] ?? '20' }}px;">
                                <div>{!! $block['content'] !!}</div>
                            </div>
                        @elseif($type === 'image')
                            @if (!empty($block['url']))
                                <div class="pb-image">
                                    @if (Str::startsWith($block['url'], 'http'))
                                        <img src="{{ $block['url'] }}" alt="{{ $block['caption'] ?? 'Page Image' }}">
                                    @else
                                        <img src="{{ asset('storage/' . $block['url']) }}"
                                            alt="{{ $block['caption'] ?? 'Page Image' }}">
                                    @endif
                                    @if (!empty($block['caption']))
                                        <div class="pb-image-caption">{{ $block['caption'] }}</div>
                                    @endif
                                </div>
                            @endif
                        @elseif($type === 'video')
                            @if (!empty($block['url']))
                                @php
                                    $embedUrl = $block['url'];
                                    if (
                                        preg_match(
                                            '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|win/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i',
                                            $block['url'],
                                            $match,
                                        )
                                    ) {
                                        $embedUrl = 'https://www.youtube.com/embed/' . $match[1];
                                    }
                                @endphp
                                <div class="pb-video">
                                    <iframe src="{{ $embedUrl }}" allowfullscreen></iframe>
                                </div>
                            @endif
                        @elseif($type === 'link')
                            @if (!empty($block['url']))
                                <div class="pb-link-container">
                                    <a href="{{ $block['url'] }}" target="{{ $block['target'] ?? '_self' }}"
                                        class="btn btn-primary">
                                        {{ $block['text'] ?: __t('page.read_more', 'Read More') }}
                                    </a>
                                </div>
                            @endif
                        @elseif($type === 'banner')
                            <div class="pb-banner"
                                style="background-color: {{ $block['bg_color'] ?? '#003849' }}; color: {{ $block['text_color'] ?? '#fff' }}; padding: {{ $block['height'] ?? '300' }}px 20px; @if (!empty($block['bg_image'])) background-image: url('{{ Str::startsWith($block['bg_image'], 'http') ? $block['bg_image'] : asset('storage/' . $block['bg_image']) }}'); background-size: cover; background-position: center; @endif">
                                @if (!empty($block['title']))
                                    <h2>{{ $block['title'] }}</h2>
                                @endif
                                @if (!empty($block['subtitle']))
                                    <p>{{ $block['subtitle'] }}</p>
                                @endif
                            </div>
                        @elseif($type === 'file')
                            @if (!empty($block['path']))
                                @php $fileUrl = Str::startsWith($block['path'], 'http') ? $block['path'] : asset('storage/' . $block['path']); @endphp
                                <div class="pb-link-container" style="margin: 30px 0;">
                                    <a href="{{ $fileUrl }}" class="pb-file-download" download>
                                        <i class="fa-solid fa-file-pdf" style="font-size: 28px; color: #ef4444;"></i>
                                        <div style="text-align: left;">
                                            <div style="font-size: 14px; font-weight: bold; color: var(--dark);">
                                                {{ $block['label'] ?: __t('page.download_attachment', 'Download Attachment') }}
                                            </div>
                                            <div style="font-size: 11px; color: var(--text-muted);">
                                                {{ __t('page.download_hint', 'Click to download (PDF/Doc file)') }}</div>
                                        </div>
                                    </a>
                                </div>
                            @endif
                        @endif
                    @endforeach
                @endif
            </div>
        </div>
    </section>
@endsection

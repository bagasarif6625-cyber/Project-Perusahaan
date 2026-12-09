{{-- Pemakaian: @include('partials.project-card', ['project' => $project]) --}}
@php
    $portfolioImages = [
        'Internet Dedicated Perkantoran Medika' => 'Internet Dedicated Perkantoran Medika.jpeg',
        'Wi-Fi & Bandwidth Shaping Game Center' => 'Wi-Fi & Bandwidth Shaping Game Center.jpeg',
        'Jaringan Intranet VPN/MPLS Antar Cabang' => 'Jaringan Intranet VPNMPLS Antar Cabang.jpeg',
        'Managed Network & NOC Monitoring 24/7' => 'Managed Network & NOC Monitoring 247.jpeg',
        'Penataan Server Room & Cabling Management' => 'Penataan Server Room & Cabling Management.jpeg',
        'Internet Temporary High-Speed Event' => 'Internet Temporary High-Speed Event.jpeg',
    ];
    $portfolioImage = $project->image_path
        ? asset('storage/' . $project->image_path)
        : (isset($portfolioImages[$project->title]) ? asset('images/' . $portfolioImages[$project->title]) : null);
@endphp
<article class="project-card reveal" data-category="{{ $project->category }}">
    <div class="project-cover" style="--from: {{ $project->color_from }}; --to: {{ $project->color_to }}">
        @if ($portfolioImage)
            <img class="project-image" src="{{ $portfolioImage }}" alt="{{ $project->title }}" loading="lazy">
        @endif
        <span class="project-badge">{{ $project->category }}</span>
        @unless ($portfolioImage)
            <span class="project-initial" aria-hidden="true">{{ mb_strtoupper(mb_substr($project->title, 0, 1)) }}</span>
        @endunless
    </div>
    <div class="project-body">
        <div class="project-meta">{{ $project->client }} · {{ $project->year }}</div>
        <h3>{{ $project->title }}</h3>
        <p>{{ $project->description }}</p>
    </div>
</article>

{{-- resources/views/v.blade.php --}}
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Emails & Phones</title>
    <style>
        body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial; margin:24px; background:#f6f7fb; color:#111; }
        .wrap { max-width:1100px; margin:0 auto; background:#fff; padding:18px; border-radius:8px; box-shadow:0 6px 20px rgba(14,20,40,0.06); }
        h1 { margin:0 0 8px; font-size:20px; }
        .counts { color:#6b7280; margin-bottom:16px; }
        .grid { display:grid; grid-template-columns: 1fr 1fr; gap:18px; }
        .card { background:#fbfdff; border:1px solid #eef2ff; padding:12px; border-radius:8px; min-height:260px; overflow:auto; }
        ul { list-style:none; padding:0; margin:0; }
        li { padding:8px; border-bottom:1px dashed #eee; font-size:14px; word-break:break-all; }
        li:last-child{ border-bottom:none; }
        .empty { color:#9ca3af; padding:12px; }
        .actions { margin-top:12px; display:flex; gap:8px; }
        .btn { padding:8px 10px; border-radius:6px; border:1px solid #e5e7eb; background:#fff; cursor:pointer; font-size:14px; }
        .btn-primary { background:#6c3dd9; color:#fff; border-color:transparent; }
        .small { font-size:13px; color:#6b7280; }
        .search { margin-bottom:12px; display:flex; gap:8px; }
        .search input { flex:1; padding:8px; border-radius:6px; border:1px solid #e5e7eb; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Collected Contacts</h1>
    <p class="counts small">Emails: <strong>{{ $emails->count() }}</strong> • Phones: <strong>{{ $phones->count() }}</strong></p>

    {{-- Optional client-side search/filter --}}
    <div class="search">
        <input id="q" placeholder="Filter emails/phones (client-side)" />
        <button class="btn" id="clear">Clear</button>
    </div>

    <div class="grid">
        <div>
            <div class="card">
                <strong>Emails</strong>
                @if($emails->isEmpty())
                    <div class="empty">No emails found.</div>
                @else
                    <ul id="email-list">
                        @foreach($emails as $e)
                            <li data-value="{{ e($e) }}"><a href="mailto:{{ e($e) }}">{{ e($e) }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <div>
            <div class="card">
                <strong>Phones</strong>
                @if($phones->isEmpty())
                    <div class="empty">No phone numbers found.</div>
                @else
                    <ul id="phone-list">
                        @foreach($phones as $p)
                            <li data-value="{{ e($p) }}"><a href="tel:{{ e($p) }}">{{ e($p) }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    // simple client-side filter
    const q = document.getElementById('q');
    const clear = document.getElementById('clear');
    const emailList = document.getElementById('email-list');
    const phoneList = document.getElementById('phone-list');

    function filterList(term) {
        const t = (term || '').toLowerCase();
        if (emailList) {
            [...emailList.children].forEach(li => {
                li.style.display = li.dataset.value.toLowerCase().includes(t) ? '' : 'none';
            });
        }
        if (phoneList) {
            [...phoneList.children].forEach(li => {
                li.style.display = li.dataset.value.toLowerCase().includes(t) ? '' : 'none';
            });
        }
    }

    q?.addEventListener('input', (e) => filterList(e.target.value));
    clear?.addEventListener('click', () => { q.value=''; filterList(''); });
</script>
</body>
</html>

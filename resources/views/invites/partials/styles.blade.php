<style>
  .inv { --inv-green: #0d3f33; --inv-gold: #e5bd55; --inv-muted: #6b7671; --inv-rule: #e3e6e1; }
  .inv .inv-head { display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; }
  .inv .inv-head h2 { margin: 0; }
  .inv .inv-sub { margin: 4px 0 0; color: var(--inv-muted); }
  .inv .inv-code { font-family: 'Courier New', Courier, monospace; font-weight: 700; letter-spacing: .06em; color: var(--inv-green); }
  .inv .inv-pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; white-space: nowrap; }
  .inv .inv-pill.is-registered { background: #dcefe4; color: #17603f; }
  .inv .inv-pill.is-emailed { background: #fbf0cf; color: #7a5b0c; }
  .inv .inv-pill.is-not-sent { background: #eceeeb; color: #4d5752; }
  .inv .inv-muted { color: var(--inv-muted); font-size: 12px; }
  .inv .inv-filters { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-bottom: 14px; }
  .inv .inv-filters .form-control { width: auto; min-width: 160px; display: inline-block; }
  .inv .inv-filters input[type=search] { min-width: 280px; }
  .inv .inv-tabs { display: flex; flex-wrap: wrap; gap: 18px; margin: 0 0 14px; padding: 0; list-style: none; border-bottom: 1px solid var(--inv-rule); }
  .inv .inv-tabs a { display: inline-block; padding: 8px 0; color: var(--inv-muted); font-weight: 600; border-bottom: 2px solid transparent; margin-bottom: -1px; }
  .inv .inv-tabs a.active { color: var(--inv-green); border-bottom-color: var(--inv-gold); }
  .inv .inv-table td, .inv .inv-table th { vertical-align: middle !important; }
  .inv .inv-actions { display: flex; gap: 6px; justify-content: flex-end; flex-wrap: wrap; }
  .inv .inv-actions form { margin: 0; }
  .inv .inv-empty { padding: 40px 0; text-align: center; color: var(--inv-muted); }
  .inv .inv-group { padding: 18px 0 6px; border-top: 1px solid var(--inv-rule); }
  .inv .inv-group h4 { margin: 0 0 12px; font-weight: 700; }
  .inv .inv-dl { margin: 0; }
  .inv .inv-dl div { display: flex; gap: 14px; padding: 8px 0; border-bottom: 1px solid var(--inv-rule); }
  .inv .inv-dl dt { flex: 0 0 130px; color: var(--inv-muted); font-weight: 600; }
  .inv .inv-dl dd { margin: 0; }
  .inv .inv-frame { width: 100%; height: 900px; border: 1px solid var(--inv-rule); border-radius: 8px; background: #e7ebe6; }
  .inv .inv-bigcode { font-size: 28px; margin: 4px 0 12px; }
  .inv .inv-stack > * + * { margin-top: 8px; }
  .inv .inv-stack .btn, .inv .inv-stack form .btn { width: 100%; }
</style>

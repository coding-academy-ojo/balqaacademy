@extends('layouts.admin')

@section('title')
    Applicants Profile
@endsection

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('admin-assets/css/pages/app-users.min.css') }}">
    <style>
        :root {
            --oj-primary:        #FF6600;
            --oj-primary-dark:   #E55A00;
            --oj-primary-light:  #FFF3EB;
            --oj-primary-border: #FFD5B5;
            --oj-primary-text:   #CC5200;
        }

        .oj-page, .oj-page *, .oj-page *::before, .oj-page *::after,
        .oj-topbar, .oj-topbar *, .oj-modal, .oj-modal * {
            box-sizing: border-box;
        }

        .oj-topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 10px clamp(12px, 3vw, 24px);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px 10px;
            font-size: 13px;
            min-width: 0;
        }
        .oj-topbar-brand { display: inline-flex; align-items: center; gap: 8px; min-width: 0; }
        .oj-brand-logo { width: 32px; height: 32px; border-radius: 6px; object-fit: cover; flex-shrink: 0; }
        .oj-topbar .sep { color: #cbd5e1; flex-shrink: 0; }
        .oj-topbar-name {
            font-weight: 600; color: #1e293b;
            overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 240px;
        }
        .oj-topbar-id { margin-left: auto; color: #94a3b8; font-size: 11px; white-space: nowrap; }

        .oj-page {
            background: #f8fafc;
            padding: clamp(12px, 3vw, 24px);
            min-height: calc(100vh - 60px);
            overflow-x: clip;
        }

        .oj-profile-card {
            background: #fff; border: 1px solid #e2e8f0; border-radius: 16px;
            overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,.06); margin-bottom: 18px;
        }
        .oj-profile-card-inner { display: flex; min-width: 0; }
        .oj-photo-panel {
            flex-shrink: 0; width: 220px;
            background: linear-gradient(160deg, #FF6600 0%, #E55A00 100%);
            display: flex; flex-direction: column; align-items: center; justify-content: space-between;
            padding: 22px 18px; gap: 14px;
        }
        .oj-photo-wrap { display: flex; flex-direction: column; align-items: center; gap: 10px; width: 100%; min-width: 0; }
        .oj-avatar {
            width: 148px; height: 176px; background: #E55A00; border: 4px solid #fff; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 38px; font-weight: 800; color: #fff; overflow: hidden;
            box-shadow: 0 6px 20px rgba(0,0,0,.25); flex-shrink: 0;
        }
        .oj-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .oj-photo-label { color: #fff; font-size: 10px; font-weight: 600; opacity: .85; letter-spacing: .1em; text-transform: uppercase; }
        .oj-id-badge { width: 100%; background: rgba(0,0,0,.2); border-radius: 10px; padding: 8px 10px; text-align: center; min-width: 0; }
        .oj-id-badge-label { color: #fff; font-size: 9px; font-weight: 600; opacity: .75; text-transform: uppercase; letter-spacing: .12em; margin-bottom: 2px; }
        .oj-id-badge-value { color: #fff; font-size: 12.5px; font-weight: 700; overflow-wrap: anywhere; }

        .oj-info-panel { flex: 1; min-width: 0; padding: clamp(16px, 3vw, 24px); display: flex; flex-direction: column; justify-content: space-between; gap: 16px; }
        .oj-info-top { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 12px 16px; }
        .oj-info-top > div:first-child { min-width: 0; flex: 1 1 240px; }
        .oj-profile-name { font-size: clamp(18px, 3.5vw, 22px); font-weight: 800; color: #0f172a; line-height: 1.2; overflow-wrap: anywhere; }
        .oj-profile-name-ar { font-size: 14px; color: #64748b; margin-top: 4px; direction: rtl; text-align: start; }
        .oj-header-actions { display: flex; flex-wrap: wrap; gap: 8px; }

        .oj-btn-primary {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            background: var(--oj-primary); color: #fff !important; border: none; border-radius: 8px;
            padding: 8px 14px; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; white-space: nowrap;
        }
        .oj-btn-primary:hover { background: var(--oj-primary-dark); color: #fff !important; }
        .oj-btn-danger-soft {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            background: #fef2f2; color: #dc2626 !important; border: 1px solid #fecaca; border-radius: 8px;
            padding: 8px 14px; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; white-space: nowrap;
        }
        .oj-btn-danger-soft:hover { background: #fee2e2; }

        .oj-header-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px 20px; border-top: 1px solid #f1f5f9; padding-top: 16px; }
        .oj-info-field-label { font-size: 9.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .09em; color: #94a3b8; margin-bottom: 2px; }
        .oj-info-field-value { font-size: 13px; font-weight: 600; color: #1e293b; overflow-wrap: anywhere; }

        .oj-badge { display: inline-flex; align-items: center; gap: 6px; border-radius: 999px; padding: 4px 12px; font-size: 11px; font-weight: 700; max-width: 100%; }
        .oj-badge::before { content: ''; width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }
        .oj-badge-success { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
        .oj-badge-success::before { background: #22c55e; }
        .oj-badge-danger { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .oj-badge-danger::before { background: #ef4444; }
        .oj-badge-warning { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
        .oj-badge-warning::before { background: #f59e0b; }
        .oj-badge-secondary { background: #f8fafc; color: #475569; border: 1px solid #e2e8f0; }
        .oj-badge-secondary::before { background: #94a3b8; }

        .oj-pipeline-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px clamp(12px, 3vw, 24px); margin-bottom: 18px; box-shadow: 0 1px 4px rgba(0,0,0,.06); overflow-x: auto; }
        .oj-pipeline-label { font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: .1em; color: var(--oj-primary-text); margin-bottom: 14px; }
        .oj-pipeline { display: flex; align-items: center; min-width: 340px; }
        .oj-pipeline-item { display: flex; flex-direction: column; align-items: center; flex: 1; min-width: 0; }
        .oj-pipeline-step { width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; margin-bottom: 6px; flex-shrink: 0; }
        .oj-step-done { background: var(--oj-primary); color: #fff; }
        .oj-step-active { background: var(--oj-primary-light); color: var(--oj-primary); outline: 2px solid var(--oj-primary); outline-offset: 2px; }
        .oj-step-rejected { background: #fef2f2; color: #ef4444; outline: 2px solid #ef4444; outline-offset: 2px; }
        .oj-label-rejected { color: #ef4444; }
        .oj-step-pending { background: #f1f5f9; color: #94a3b8; }
        .oj-pipeline-label-step { font-size: 10px; font-weight: 600; text-align: center; line-height: 1.25; }
        .oj-label-done { color: var(--oj-primary); }
        .oj-label-active { color: var(--oj-primary-dark); }
        .oj-label-pending { color: #94a3b8; }
        .oj-pipeline-line { flex: 1; height: 2px; margin-bottom: 22px; min-width: 12px; }
        .oj-line-done { background: var(--oj-primary); }
        .oj-line-rejected { background: #fca5a5; }
        .oj-line-pending { background: #e2e8f0; }

        .oj-layout { display: flex; gap: 20px; min-width: 0; }
        .oj-main { flex: 1; min-width: 0; }
        .oj-sidebar { width: 280px; flex-shrink: 0; }
        .oj-section { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: clamp(14px, 3vw, 20px); margin-bottom: 16px; min-width: 0; }
        .oj-section-title { font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: .1em; color: var(--oj-primary-text); margin-bottom: 14px; }

        .oj-tabs { display: flex; flex-wrap: wrap; gap: 4px; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 4px; margin-bottom: 18px; box-shadow: 0 1px 4px rgba(0,0,0,.06); }
        .oj-tab { flex: 1 1 130px; display: flex; align-items: center; justify-content: center; gap: 6px; padding: 9px 12px; border-radius: 8px; font-size: 12.5px; font-weight: 600; color: #64748b; cursor: pointer; border: none; background: transparent; text-decoration: none; white-space: nowrap; }
        .oj-tab:hover { background: #f8fafc; color: #1e293b; }
        .oj-tab.active { background: var(--oj-primary) !important; color: #fff !important; }

        .oj-field-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: #94a3b8; margin-bottom: 2px; }
        .oj-field-value { font-size: 13px; font-weight: 600; color: #1e293b; overflow-wrap: anywhere; }
        .oj-info-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px 20px; }

        .oj-lang-row { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 6px 10px; margin-bottom: 10px; }
        .oj-lang-label { font-size: 13px; color: #475569; }
        .oj-lang-right { display: flex; align-items: center; gap: 8px; }
        .oj-lang-bars { display: flex; gap: 3px; }
        .oj-bar { width: 18px; height: 6px; border-radius: 99px; background: #e2e8f0; }
        .oj-bar.filled { background: var(--oj-primary); }
        .oj-lang-text { font-size: 11px; color: #64748b; min-width: 72px; text-align: right; }

        .oj-contact-card { display: flex; align-items: flex-start; gap: 12px; background: var(--oj-primary-light); border-radius: 10px; padding: 12px; min-width: 0; }
        .oj-contact-card > div:last-child { min-width: 0; overflow-wrap: anywhere; }
        .oj-contact-avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--oj-primary); color: #fff; font-weight: 700; font-size: 14px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .oj-contact-role { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: var(--oj-primary-text); margin-bottom: 2px; }
        .oj-contact-name { font-size: 13px; font-weight: 700; color: #1e293b; }
        .oj-contact-phone { font-size: 12px; color: #64748b; margin-top: 2px; }

        .oj-doc-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; height: 100%; }
        .oj-doc-title { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: var(--oj-primary-text); margin-bottom: 10px; }
        .oj-doc-preview { background: var(--oj-primary-light); border-radius: 8px; min-height: 140px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; overflow: hidden; }
        .oj-doc-preview img, .oj-doc-preview iframe { width: 100%; max-width: 100%; border-radius: 6px; }
        .oj-doc-placeholder-text { font-size: 11px; color: var(--oj-primary-text); font-weight: 600; }
        .oj-doc-actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .oj-btn-view { flex: 1 1 70px; border: 1px solid var(--oj-primary-border); background: var(--oj-primary-light); color: var(--oj-primary); border-radius: 6px; padding: 6px; font-size: 11px; font-weight: 700; text-align: center; text-decoration: none; }
        .oj-btn-del-soft { flex: 1 1 70px; border: 1px solid #fecaca; background: #fef2f2; color: #ef4444; border-radius: 6px; padding: 6px; font-size: 11px; font-weight: 700; text-align: center; text-decoration: none; }

        .oj-q-item { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; margin-bottom: 10px; }
        .oj-q-inner { display: flex; gap: 12px; padding: 14px 16px; min-width: 0; }
        .oj-q-num { flex-shrink: 0; width: 28px; height: 28px; border-radius: 50%; background: var(--oj-primary); color: #fff; font-size: 12px; font-weight: 700; display: flex; align-items: center; justify-content: center; margin-top: 2px; }
        .oj-q-question { font-size: 13px; font-weight: 700; color: #1e293b; margin-bottom: 8px; overflow-wrap: anywhere; }
        .oj-q-answer { font-size: 13px; color: #475569; line-height: 1.6; background: var(--oj-primary-light); border: 1px solid var(--oj-primary-border); border-radius: 8px; padding: 10px 14px; overflow-wrap: anywhere; }

        .oj-code-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; height: 100%; }
        .oj-code-header { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 12px; }
        .oj-code-lang { display: flex; align-items: center; gap: 6px; font-size: 13.5px; font-weight: 800; color: #1e293b; }
        .oj-code-status-pill { font-size: 11px; font-weight: 700; border-radius: 999px; padding: 2px 10px; white-space: nowrap; }
        .oj-code-preview { border-radius: 8px; min-height: 128px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; overflow: hidden; }

        .oj-sidebar-row { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 8px 0; border-bottom: 1px solid #f8fafc; font-size: 12px; }
        .oj-sidebar-row:last-child { border-bottom: none; }
        .oj-sidebar-row .label { color: #64748b; }
        .oj-sidebar-row .val { font-weight: 700; color: var(--oj-primary); text-align: right; }
        .oj-sidebar-row .val-neutral { font-weight: 700; color: #1e293b; text-align: right; }

        .oj-checklist-item { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; font-size: 13px; }
        .oj-check-icon { width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .oj-check-icon.done { background: var(--oj-primary-light); color: var(--oj-primary); }
        .oj-check-icon.pending { background: #f1f5f9; color: #94a3b8; }

        .oj-quick-btn { width: 100%; display: flex; align-items: center; gap: 10px; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 8px; background: #fff; font-size: 13px; color: #475569; text-decoration: none; margin-bottom: 8px; }
        .oj-quick-btn:hover { background: #f8fafc; border-color: #cbd5e1; color: #1e293b; }
        .oj-quick-btn:last-child { margin-bottom: 0; }

        .oj-modal-stripe { height: 4px; background: linear-gradient(to right, #FF6600, #FF9A3C); }
        .oj-modal .modal-content { border-radius: 16px; overflow: hidden; border: none; box-shadow: 0 20px 60px rgba(0,0,0,.2); }
        .oj-modal .modal-header { border-bottom: 1px solid #f1f5f9; padding: 16px 20px; }
        .oj-modal .modal-title { font-size: 15px; font-weight: 800; color: #0f172a; }
        .oj-modal .modal-body { padding: 18px 20px; }
        .oj-modal .modal-footer { border-top: 1px solid #f1f5f9; padding: 12px 20px; }

        .oj-committed-yes { background:#f0fdf4; color:#15803d; border:1px solid #bbf7d0; border-radius:999px; padding:4px 12px; font-size:11px; font-weight:700; }
        .oj-committed-no { background:#fef2f2; color:#dc2626; border:1px solid #fecaca; border-radius:999px; padding:4px 12px; font-size:11px; font-weight:700; }
        .oj-btn-action { display: inline-flex; align-items: center; gap: 6px; background: var(--oj-primary); color: #fff !important; border: none; border-radius: 8px; padding: 7px 14px; font-size: 12px; font-weight: 700; text-decoration: none; cursor: pointer; white-space: nowrap; }
        .oj-btn-action:hover { background: var(--oj-primary-dark); color:#fff !important; }

        .oj-action-btn { display: flex; align-items: center; gap: 8px; width: 100%; border: 2px solid #e2e8f0; border-radius: 12px; padding: 10px 12px; font-size: 12.5px; font-weight: 600; color: #334155; background: #fff; cursor: pointer; text-align: left; }
        .oj-action-btn.selected-accepted { border-color: #10b981; background: #ecfdf5; color: #065f46; }
        .oj-action-btn.selected-rejected { border-color: #ef4444; background: #fef2f2; color: #991b1b; }
        .oj-action-btn.selected-maybe { border-color: #f59e0b; background: #fffbeb; color: #92400e; }
        .oj-reason-panel { margin-top: 10px; border: 1px solid #fecaca; border-radius: 12px; background: #fef2f2; padding: 12px; }
        .oj-reason-label { font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: .1em; color: #f87171; margin-bottom: 8px; }
        .oj-reason-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; }
        .oj-reason-item { display: flex; align-items: center; gap: 8px; border: 1px solid #fecaca; border-radius: 8px; padding: 7px 10px; font-size: 12.5px; color: #64748b; background: #fff; cursor: pointer; }
        .oj-reason-item input[type=checkbox] { accent-color: #ef4444; width: 15px; height: 15px; flex-shrink: 0; }
        .oj-reason-item.checked { border-color: #ef4444; background: #fee2e2; color: #991b1b; font-weight: 600; }
        .oj-post-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; }
        .oj-post-btn { display: flex; flex-direction: column; align-items: center; gap: 6px; border: 2px solid #e2e8f0; border-radius: 12px; padding: 12px 8px; font-size: 12px; font-weight: 600; color: #334155; background: #fff; cursor: pointer; text-align: center; }
        .oj-post-btn.selected-accepted { border-color: #10b981; background: #ecfdf5; color: #065f46; }
        .oj-post-btn.selected-rejected { border-color: #ef4444; background: #fef2f2; color: #991b1b; }
        .oj-post-btn.selected-maybe { border-color: #f59e0b; background: #fffbeb; color: #92400e; }
        .oj-action-group-label { font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: .1em; color: #94a3b8; margin-bottom: 8px; }
        .oj-confirm-btn:disabled { opacity: .4; cursor: not-allowed; }

        @media (max-width: 1199.98px) { .oj-header-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 991.98px) {
            .oj-layout { flex-direction: column; }
            .oj-sidebar { width: 100%; }
            .oj-profile-card-inner { flex-direction: column; }
            .oj-photo-panel { width: 100%; flex-direction: row; flex-wrap: wrap; justify-content: center; padding: 18px; }
            .oj-photo-wrap { width: auto; flex-direction: row; gap: 14px; }
            .oj-avatar { width: 84px; height: 98px; font-size: 26px; border-radius: 12px; }
            .oj-id-badge { width: auto; min-width: 180px; }
        }
        @media (max-width: 575.98px) {
            .oj-topbar-name { max-width: 150px; }
            .oj-photo-wrap { flex-direction: column; width: 100%; }
            .oj-avatar { width: 104px; height: 120px; }
            .oj-id-badge { width: 100%; }
            .oj-header-actions { width: 100%; }
            .oj-header-actions > * { flex: 1; }
            .oj-header-grid, .oj-info-grid, .oj-reason-grid, .oj-post-grid, .oj-pre-grid { grid-template-columns: 1fr !important; gap: 12px; }
            .oj-tabs { flex-wrap: nowrap; overflow-x: auto; -webkit-overflow-scrolling: touch; }
            .oj-tab { flex: 0 0 auto; }
            .oj-q-inner { flex-direction: column; gap: 8px; }
        }
    </style>
@endsection

@section('main')
@php
    $totalQuestionnaires = App\Questionnaire::count();
    $userQuestionnairesCount = $user->questionnaires->count();
    $englishQuiz = App\EnglishQuiz::where('user_id', $user->id)->first();
    $codeChallenge = App\CodeChallenge::where('user_id', $user->id)->first();

    $resultLabels = [
        'accepted_1st'   => 'Accepted 1st Filtration',
        'rejected_pre'   => 'Rejected (Pre-Interview)',
        'accepted_final' => 'Accepted Final List',
        'rejected_final' => 'Rejected Final List',
        'waitlist'       => 'Waitlist',
    ];
    $resultLabel = $resultLabels[$user->result_1] ?? ($user->result_1 ?: 'No Result Yet');

    if (in_array($user->result_1, ['accepted_1st', 'accepted_final'])) {
        $resultBadgeClass = 'oj-badge-success';
    } elseif (in_array($user->result_1, ['rejected_pre', 'rejected_final'])) {
        $resultBadgeClass = 'oj-badge-danger';
    } elseif ($user->result_1 === 'waitlist') {
        $resultBadgeClass = 'oj-badge-warning';
    } else {
        $resultBadgeClass = 'oj-badge-secondary';
        $resultLabel = 'No Result Yet';
    }
@endphp

<div class="oj-topbar">
    <div class="oj-topbar-brand">
        <img src="https://assets.orange.com/medias/domain12751/media31/5638-uqehpq755w-preview.jpg" alt="Orange Jordan" class="oj-brand-logo">
        <span style="font-weight:800;color:#1e293b;">Orange Coding Academy</span>
    </div>
    <span class="sep">|</span>
    <a href="{{ route('users.index') }}" style="color:#64748b;text-decoration:none;white-space:nowrap;">← Applicants</a>
    <span class="sep">/</span>
    <span class="oj-topbar-name">{{ $user->en_first_name }} {{ $user->en_last_name }}</span>
    <span class="oj-topbar-id">#{{ $user->id }}</span>
</div>

<div class="oj-page">
    {{-- Profile header card --}}
    <div class="oj-profile-card">
        <div class="oj-profile-card-inner">
            <div class="oj-photo-panel">
                <div class="oj-photo-wrap">
                    <div class="oj-avatar">
                        @if($user->personal_img)
                            <img src="{{ asset('storage/' . $user->personal_img) }}" alt="Personal photo">
                        @else
                            {{ strtoupper(substr($user->en_first_name ?? '', 0, 1)) }}{{ strtoupper(substr($user->en_last_name ?? '', 0, 1)) }}
                        @endif
                    </div>
                    <div style="text-align:center;">
                        <div class="oj-photo-label">User Photo</div>
                        <div class="oj-id-badge-value">ID: {{ $user->identity_number ?? '—' }}</div>
                    </div>
                </div>
                <div class="oj-id-badge">
                    <div class="oj-id-badge-label">Application ID</div>
                    <div class="oj-id-badge-value">#{{ $user->id }}</div>
                    <div class="oj-id-badge-value" style="font-size:11.5px;font-weight:500;">{{ $user->email }}</div>
                </div>
            </div>

            <div class="oj-info-panel">
                <div class="oj-info-top">
                    <div>
                        <div class="oj-profile-name text-capitalize">
                            {{ $user->en_first_name }} {{ $user->en_second_name }} {{ $user->en_third_name }} {{ $user->en_last_name }}
                        </div>
                        <div class="oj-profile-name-ar">
                            {{ $user->ar_first_name }} {{ $user->ar_second_name }} {{ $user->ar_third_name }} {{ $user->ar_last_name }}
                        </div>
                        <div style="margin-top:10px;">
                            <span class="oj-badge {{ $resultBadgeClass }}">{{ $resultLabel }}</span>
                        </div>
                    </div>
                    <div class="oj-header-actions">
                        <button type="button" class="oj-btn-primary" data-toggle="modal" data-target="#statusModal">
                            ✏️ Update Status
                        </button>
                        <a href="{{ url('/admin/users/' . $user->id . '/destroy') }}" class="oj-btn-danger-soft">
                            🗑 Delete
                        </a>
                    </div>
                </div>

                <div class="oj-header-grid">
                    <div>
                        <div class="oj-info-field-label">Date of Birth</div>
                        <div class="oj-info-field-value">@if($user->day) {{ $user->day }}/{{ $user->month }}/{{ $user->year }} @else — @endif</div>
                    </div>
                    <div>
                        <div class="oj-info-field-label">Age</div>
                        <div class="oj-info-field-value">{{ $age ?? '—' }} years</div>
                    </div>
                    <div>
                        <div class="oj-info-field-label">Gender</div>
                        <div class="oj-info-field-value">
                            @if((string)$user->gender === '1') Male @elseif((string)$user->gender === '0') Female @else — @endif
                        </div>
                    </div>
                    <div>
                        <div class="oj-info-field-label">Nationality</div>
                        <div class="oj-info-field-value">
                            @if((string)$user->nationality === '1') Jordanian @elseif((string)$user->nationality === '0') Non-Jordanian @else — @endif
                        </div>
                    </div>
                    <div>
                        <div class="oj-info-field-label">Phone Number</div>
                        <div class="oj-info-field-value">{{ $user->mobile ?? '—' }}</div>
                    </div>
                    <div>
                        <div class="oj-info-field-label">City</div>
                        <div class="oj-info-field-value">{{ $user->city ?? '—' }}</div>
                    </div>
                    <div>
                        <div class="oj-info-field-label">Address</div>
                        <div class="oj-info-field-value">{{ $user->address ?? '—' }}</div>
                    </div>
                    <div>
                        <div class="oj-info-field-label">Education Level</div>
                        <div class="oj-info-field-value">{{ $user->educational_level ?? '—' }}</div>
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <div class="oj-info-field-label">Background</div>
                        <div class="oj-info-field-value">{{ $user->educational_background ?? '—' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Pipeline --}}
    @php
        $pipelineStages = ['Submitted', '1st Filtration', 'Interview', 'Final List'];
        $stageMap = [
            'accepted_1st'   => ['done', 'active',   'pending', 'pending'],
            'rejected_pre'   => ['done', 'rejected', 'pending', 'pending'],
            'accepted_final' => ['done', 'done',     'done',    'active'],
            'rejected_final' => ['done', 'done',     'done',    'rejected'],
            'waitlist'       => ['done', 'done',     'done',    'active'],
        ];
        $stageStatuses = $stageMap[$user->result_1] ?? ['active', 'pending', 'pending', 'pending'];
    @endphp
    <div class="oj-pipeline-card">
        <div class="oj-pipeline-label">Application Pipeline</div>
        <div class="oj-pipeline">
            @foreach($pipelineStages as $index => $stage)
                @php $s = $stageStatuses[$index]; @endphp
                <div class="oj-pipeline-item">
                    @if($s === 'done')
                        <div class="oj-pipeline-step oj-step-done">✓</div>
                        <span class="oj-pipeline-label-step oj-label-done">{{ $stage }}</span>
                    @elseif($s === 'active')
                        <div class="oj-pipeline-step oj-step-active">{{ $index + 1 }}</div>
                        <span class="oj-pipeline-label-step oj-label-active">{{ $stage }}</span>
                    @elseif($s === 'rejected')
                        <div class="oj-pipeline-step oj-step-rejected">✕</div>
                        <span class="oj-pipeline-label-step oj-label-rejected">{{ $stage }}</span>
                        <span style="font-size:9px;font-weight:700;color:#f87171;margin-top:2px;">Rejected</span>
                    @else
                        <div class="oj-pipeline-step oj-step-pending">{{ $index + 1 }}</div>
                        <span class="oj-pipeline-label-step oj-label-pending">{{ $stage }}</span>
                    @endif
                </div>
                @if($index < count($pipelineStages) - 1)
                    @php $lineClass = $s === 'done' ? 'oj-line-done' : ($s === 'rejected' ? 'oj-line-rejected' : 'oj-line-pending'); @endphp
                    <div class="oj-pipeline-line {{ $lineClass }}"></div>
                @endif
            @endforeach
        </div>
    </div>

    {{-- Layout --}}
    <div class="oj-layout">
        <div class="oj-main">
            <div class="oj-tabs" role="tablist">
                <a class="oj-tab active" id="tab-personal" href="#" onclick="switchTab('personal'); return false;">👤 Personal Info</a>
                <a class="oj-tab" id="tab-questionnaire" href="#" onclick="switchTab('questionnaire'); return false;">📋 Questionnaire</a>
                <a class="oj-tab" id="tab-english" href="#" onclick="switchTab('english'); return false;">🔤 English Quiz</a>
                <a class="oj-tab" id="tab-code" href="#" onclick="switchTab('code'); return false;">💻 Code Challenge</a>
            </div>

            {{-- TAB: PERSONAL INFO --}}
            <div id="pane-personal">
                <div class="row g-3 mb-2">
                    <div class="col-md-6">
                        <div class="oj-section h-100 mb-0">
                            <div class="oj-section-title">Basic Information</div>
                            <div class="oj-info-grid">
                                <div>
                                    <div class="oj-field-label">Full Name (English)</div>
                                    <div class="oj-field-value text-capitalize">{{ $user->en_first_name }} {{ $user->en_second_name }} {{ $user->en_third_name }} {{ $user->en_last_name }}</div>
                                </div>
                                <div>
                                    <div class="oj-field-label">Full Name (Arabic)</div>
                                    <div class="oj-field-value" style="direction:rtl;text-align:right;">{{ $user->ar_first_name }} {{ $user->ar_second_name }} {{ $user->ar_third_name }} {{ $user->ar_last_name }}</div>
                                </div>
                                <div>
                                    <div class="oj-field-label">Date of Birth</div>
                                    <div class="oj-field-value">@if($user->day) {{ $user->day }}/{{ $user->month }}/{{ $user->year }} @else — @endif</div>
                                </div>
                                <div>
                                    <div class="oj-field-label">Age</div>
                                    <div class="oj-field-value">{{ $age ?? '—' }}</div>
                                </div>
                                <div>
                                    <div class="oj-field-label">Gender</div>
                                    <div class="oj-field-value">@if((string)$user->gender === '1') Male @elseif((string)$user->gender === '0') Female @else — @endif</div>
                                </div>
                                <div>
                                    <div class="oj-field-label">Nationality</div>
                                    <div class="oj-field-value">@if((string)$user->nationality === '1') Jordanian @elseif((string)$user->nationality === '0') Non-Jordanian @else — @endif</div>
                                </div>
                                <div>
                                    <div class="oj-field-label">City</div>
                                    <div class="oj-field-value">{{ $user->city ?? '—' }}</div>
                                </div>
                                <div>
                                    <div class="oj-field-label">Address</div>
                                    <div class="oj-field-value">{{ $user->address ?? '—' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="oj-section h-100 mb-0">
                            <div class="oj-section-title">Education & Languages</div>
                            <div class="oj-info-grid" style="margin-bottom:14px;">
                                <div>
                                    <div class="oj-field-label">Educational Level</div>
                                    <div class="oj-field-value">{{ $user->educational_level ?? '—' }}</div>
                                </div>
                                <div>
                                    <div class="oj-field-label">Background</div>
                                    <div class="oj-field-value">{{ $user->educational_background ?? '—' }}</div>
                                </div>
                            </div>

                            <div class="oj-field-label" style="margin-bottom:10px;">Language Proficiency</div>
                            @php
                                $levels = ['beginner'=>1,'elementary'=>2,'intermediate'=>3,'upper-intermediate'=>4,'advanced'=>5,'native'=>5];
                                $langFields = [
                                    'Arabic Speaking'  => $user->ar_speaking,
                                    'Arabic Writing'   => $user->ar_writing,
                                    'English Speaking' => $user->en_speaking,
                                    'English Writing'  => $user->en_writing,
                                ];
                            @endphp
                            @foreach($langFields as $langLabel => $langValue)
                                @php $filled = $levels[strtolower(str_replace(' ', '-', (string)($langValue ?? '')))] ?? 2; @endphp
                                <div class="oj-lang-row">
                                    <span class="oj-lang-label">{{ $langLabel }}</span>
                                    <div class="oj-lang-right">
                                        <div class="oj-lang-bars">
                                            @for($i=1;$i<=5;$i++)
                                                <div class="oj-bar {{ $i <= $filled ? 'filled' : '' }}"></div>
                                            @endfor
                                        </div>
                                        <span class="oj-lang-text text-capitalize">{{ $langValue ?? '—' }}</span>
                                    </div>
                                </div>
                            @endforeach

                            <div style="border-top:1px solid #f1f5f9;padding-top:12px;display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:4px;">
                                <span style="font-size:13px;color:#475569;font-weight:500;">Commitment Confirmed</span>
                                @if((string)$user->is_committed === '1')
                                    <span class="oj-committed-yes">✓ Confirmed</span>
                                @elseif((string)$user->is_committed === '0')
                                    <span class="oj-committed-no">✗ Not Confirmed</span>
                                @else
                                    <span style="font-size:12px;color:#94a3b8;">—</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Emergency Contacts --}}
                <div class="oj-section">
                    <div class="oj-section-title">Emergency Contacts</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="oj-contact-card">
                                <div class="oj-contact-avatar">{{ $user->fullName_1 ? strtoupper(substr($user->fullName_1, 0, 1)) : '?' }}</div>
                                <div>
                                    <div class="oj-contact-role">Contact 1 · {{ $user->relative_relation_1 ?? '—' }}</div>
                                    <div class="oj-contact-name">{{ $user->fullName_1 ?? '—' }}</div>
                                    <div class="oj-contact-phone">{{ $user->relative_mobile_1 ?? '—' }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="oj-contact-card">
                                <div class="oj-contact-avatar">{{ $user->fullName_2 ? strtoupper(substr($user->fullName_2, 0, 1)) : '?' }}</div>
                                <div>
                                    <div class="oj-contact-role">Contact 2 · {{ $user->relative_relation_2 ?? '—' }}</div>
                                    <div class="oj-contact-name">{{ $user->fullName_2 ?? '—' }}</div>
                                    <div class="oj-contact-phone">{{ $user->relative_mobile_2 ?? '—' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Documents --}}
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="oj-doc-card">
                            <div class="oj-doc-title">National ID</div>
                            <div class="oj-doc-preview">
                                @if($user->id_img)
                                    <img src="{{ asset('storage/' . $user->id_img) }}" alt="National ID">
                                @else
                                    <span style="font-size:28px;">🪪</span>
                                    <span class="oj-doc-placeholder-text">Not uploaded</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="oj-doc-card">
                            <div class="oj-doc-title">Social Security</div>
                            <div class="oj-doc-preview">
                                @if($user->social_security_img)
                                    @php
                                        $ssPath = asset('storage/' . $user->social_security_img);
                                        $ssExt  = strtolower(pathinfo($user->social_security_img, PATHINFO_EXTENSION));
                                    @endphp
                                    @if(in_array($ssExt, ['jpg','jpeg','png']))
                                        <img class="img-fluid" src="{{ $ssPath }}" alt="Social Security">
                                    @elseif($ssExt === 'pdf')
                                        <iframe src="{{ $ssPath }}" width="100%" height="130px" frameborder="0"></iframe>
                                    @else
                                        <span class="oj-doc-placeholder-text">No preview available</span>
                                    @endif
                                    <div class="oj-doc-actions" style="width:100%;padding:6px;">
                                        <a href="{{ $ssPath }}" target="_blank" class="oj-btn-view">View</a>
                                        <a href="{{ url('/admin/users/' . $user->id . '/delete-social-security-image') }}" class="oj-btn-del-soft">Delete</a>
                                    </div>
                                @else
                                    <span style="font-size:28px;">📄</span>
                                    <span class="oj-doc-placeholder-text">Not uploaded</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="oj-doc-card">
                            <div class="oj-doc-title">University Certificate</div>
                            <div class="oj-doc-preview">
                                @if($user->vaccination_img)
                                    @php
                                        $ucPath = asset('storage/' . $user->vaccination_img);
                                        $ucExt  = strtolower(pathinfo($user->vaccination_img, PATHINFO_EXTENSION));
                                    @endphp
                                    @if(in_array($ucExt, ['jpg','jpeg','png']))
                                        <img class="img-fluid" src="{{ $ucPath }}" alt="University Certificate">
                                    @elseif($ucExt === 'pdf')
                                        <iframe src="{{ $ucPath }}" width="100%" height="130px" frameborder="0"></iframe>
                                    @else
                                        <span class="oj-doc-placeholder-text">No preview available</span>
                                    @endif
                                    <div class="oj-doc-actions" style="width:100%;padding:6px;">
                                        <a href="{{ $ucPath }}" target="_blank" class="oj-btn-view">View</a>
                                        <a href="{{ url('/admin/users/' . $user->id . '/delete-university-image') }}" class="oj-btn-del-soft">Delete</a>
                                    </div>
                                @else
                                    <span style="font-size:28px;">🎓</span>
                                    <span class="oj-doc-placeholder-text">Not uploaded</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB: QUESTIONNAIRE --}}
            <div id="pane-questionnaire" style="display:none;">
                <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;margin-bottom:14px;">
                    @if($userQuestionnairesCount == $totalQuestionnaires && $totalQuestionnaires > 0)
                        <span class="oj-badge oj-badge-success">Completed</span>
                    @elseif($userQuestionnairesCount == 0)
                        <span class="oj-badge oj-badge-danger">Not Started</span>
                    @else
                        <span class="oj-badge oj-badge-warning">In Progress</span>
                    @endif
                    <a href="{{ url('/admin/users/' . $user->id . '/open-questionnaire') }}" class="oj-btn-action">Open Questionnaire</a>
                </div>

                @foreach($questionnaires ?? [] as $qi => $questionnaire)
                    @php
                        $qRow = DB::table('questionnaire_user')
                            ->where('user_id', $user->id)
                            ->where('questionnaire_id', $questionnaire->id)
                            ->first();
                    @endphp
                    <div class="oj-q-item">
                        <div class="oj-q-inner">
                            <div class="oj-q-num">{{ $qi + 1 }}</div>
                            <div style="flex:1;min-width:0;">
                                <div class="oj-q-question">{{ $questionnaire->questionnaire }}</div>
                                <div class="oj-q-answer">
                                    @if(!$qRow)
                                        <em style="color:#94a3b8;">Not submitted yet by applicant</em>
                                    @else
                                        {{ $qRow->answer }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- TAB: ENGLISH QUIZ --}}
            <div id="pane-english" style="display:none;">
                <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;margin-bottom:14px;">
                    @if($englishQuiz)
                        <span class="oj-badge oj-badge-success">Submitted</span>
                    @else
                        <span class="oj-badge oj-badge-danger">Not Submitted</span>
                    @endif
                    <a href="{{ url('/admin/users/' . $user->id . '/open-english-quiz') }}" class="oj-btn-action">Open English Quiz</a>
                </div>

                <div class="row g-3">
                    <div class="col-md-4 col-lg-3">
                        <div class="oj-section text-center mb-0">
                            <div class="oj-section-title">Score</div>
                            @php
                                $scoreNum = is_numeric($english_score ?? null) ? max(0, min(100, (int)$english_score)) : 0;
                                $circumference = 251;
                                $dashArray = ($scoreNum / 100) * $circumference;
                            @endphp
                            <div style="position:relative;width:96px;height:96px;margin:0 auto 10px;">
                                <svg width="96" height="96" viewBox="0 0 100 100" style="transform:rotate(-90deg)">
                                    <circle cx="50" cy="50" r="40" fill="none" stroke="#e2e8f0" stroke-width="10"/>
                                    <circle cx="50" cy="50" r="40" fill="none" stroke="#FF6600" stroke-width="10"
                                            stroke-dasharray="{{ $dashArray }} {{ $circumference - $dashArray }}"
                                            stroke-linecap="round"/>
                                </svg>
                                <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:800;color:#FF6600;">
                                    {{ $english_score ?? '—' }}
                                </div>
                            </div>
                            <div style="font-size:11px;color:#64748b;font-weight:600;">out of 100</div>
                        </div>
                    </div>
                    <div class="col-md-8 col-lg-9">
                        <div class="oj-section mb-0">
                            <div class="oj-section-title">Sololearn Account</div>
                            @if(($english_account_link ?? '_') === '_')
                                <span style="font-size:13px;color:#94a3b8;">—</span>
                            @else
                                <a href="{{ $english_account_link }}" target="_blank" style="color:#FF6600;font-size:13px;font-weight:600;overflow-wrap:anywhere;">
                                    {{ $english_account_link }}
                                </a>
                            @endif
                            <div style="margin-top:16px;">
                                @if(empty($english_score_image) || $english_score_image === '_')
                                    <div style="background:#FFF3EB;border-radius:8px;padding:30px;text-align:center;color:#CC5200;font-size:13px;font-weight:600;">
                                        No score screenshot uploaded
                                    </div>
                                @else
                                    <img class="img-fluid" src="{{ $english_score_image }}" alt="English quiz score" style="border-radius:8px;">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB: CODE CHALLENGE --}}
            <div id="pane-code" style="display:none;">
                <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;margin-bottom:14px;">
                    @if($codeChallenge)
                        <span class="oj-badge oj-badge-success">Submitted</span>
                    @else
                        <span class="oj-badge oj-badge-warning">In Progress</span>
                    @endif
                    <a href="{{ url('/admin/users/' . $user->id . '/open-code-challenge') }}" class="oj-btn-action">Open Code Challenge</a>
                </div>

                <div class="row g-3">
                    @foreach([
                        ['label'=>'HTML','icon'=>'🌐','cert'=>$html_certificate ?? ''],
                        ['label'=>'CSS','icon'=>'🎨','cert'=>$css_certificate ?? ''],
                        ['label'=>'JavaScript','icon'=>'⚡','cert'=>$js_certificate ?? '']
                    ] as $ch)
                        @php $certVal = trim((string)($ch['cert'] ?? '')); $hasCert = $certVal !== ''; @endphp
                        <div class="col-md-4">
                            <div class="oj-code-card">
                                <div class="oj-code-header">
                                    <div class="oj-code-lang">{{ $ch['icon'] }} {{ $ch['label'] }}</div>
                                    @if($hasCert)
                                        <span class="oj-code-status-pill" style="background:#FFF3EB;color:#CC5200;">Submitted</span>
                                    @else
                                        <span class="oj-code-status-pill" style="background:#f1f5f9;color:#94a3b8;">Pending</span>
                                    @endif
                                </div>
                                <div class="oj-code-preview" style="background:{{ $hasCert ? '#FFF3EB' : '#f8fafc' }}">
                                    @if($hasCert)
                                        <img class="img-fluid" src="{{ $certVal }}" alt="{{ $ch['label'] }} certificate" style="border-radius:6px;">
                                    @else
                                        <span style="font-size:28px;opacity:.4;">⏳</span>
                                        <span style="font-size:11px;color:#94a3b8;font-weight:600;">Not submitted yet</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="oj-sidebar">
            <div class="oj-section">
                <div class="oj-section-title">Application Status</div>
                <div class="oj-sidebar-row">
                    <span class="label">Overall Status</span>
                    <span class="val text-capitalize">{{ str_replace('_', ' ', $user->status ?? '—') }}</span>
                </div>
                <div class="oj-sidebar-row">
                    <span class="label">Questionnaire</span>
                    <span class="val-neutral">{{ $userQuestionnairesCount }} / {{ $totalQuestionnaires }}</span>
                </div>
                <div class="oj-sidebar-row">
                    <span class="label">English Quiz</span>
                    <span class="{{ $englishQuiz ? 'val' : 'val-neutral' }}">{{ $englishQuiz ? 'Submitted' : 'Pending' }}</span>
                </div>
                <div class="oj-sidebar-row">
                    <span class="label">Code Challenge</span>
                    <span class="{{ $codeChallenge ? 'val' : 'val-neutral' }}">{{ $codeChallenge ? 'Submitted' : 'Pending' }}</span>
                </div>
                <div style="border-top:1px solid #f1f5f9;padding-top:14px;margin-top:6px;">
                    <div class="oj-field-label" style="margin-bottom:8px;">Filtration Result</div>
                    <span class="oj-badge {{ $resultBadgeClass }}" style="white-space:normal;line-height:1.4;">{{ $resultLabel }}</span>
                </div>
            </div>

            <div class="oj-section">
                <div class="oj-section-title">Application Checklist</div>
                @php
                    $checklistItems = [
                        ['Personal Info',          $user->city != null && $user->educational_level != null],
                        ['Questionnaire',          $totalQuestionnaires > 0 && $userQuestionnairesCount == $totalQuestionnaires],
                        ['English Quiz',           $englishQuiz != null],
                        ['Code Challenge',         $codeChallenge != null],
                        ['ID Document',            $user->id_img != null],
                        ['Social Security',        $user->social_security_img != null],
                        ['University Certificate', $user->vaccination_img != null],
                    ];
                @endphp
                @foreach($checklistItems as [$clLabel, $clDone])
                    <div class="oj-checklist-item">
                        <div class="oj-check-icon {{ $clDone ? 'done' : 'pending' }}">
                            @if($clDone)
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                            @else
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            @endif
                        </div>
                        <span style="color:{{ $clDone ? '#1e293b' : '#94a3b8' }};">{{ $clLabel }}</span>
                    </div>
                @endforeach
            </div>

            <div class="oj-section mb-0">
                <div class="oj-section-title">Quick Actions</div>
                <a href="#" class="oj-quick-btn">📧 Send Interview Invite</a>
                <a href="#" class="oj-quick-btn">📄 Download Full Profile</a>
                <a href="#" class="oj-quick-btn">📝 Add Internal Note</a>
            </div>
        </div>
    </div>
</div>

{{-- Update status modal --}}
<div class="modal fade oj-modal" id="statusModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:520px;" role="document">
        <div class="modal-content">
            <div class="oj-modal-stripe"></div>
            <div class="modal-header">
                <div>
                    <h5 class="modal-title">Take Action</h5>
                    <small style="color:#94a3b8;">#{{ $user->id }} · {{ $user->en_first_name }} {{ $user->en_last_name }}</small>
                </div>
                <button type="button" class="close" data-dismiss="modal" style="font-size:20px;color:#94a3b8;">&times;</button>
            </div>

            <form method="get" action="{{ route('users.status', ['id' => $user->id]) }}" id="actionForm">
                <input type="hidden" name="result_1" id="hiddenResult">
                <div class="modal-body">
                    <div class="oj-action-group-label">Pre-Interview</div>
                    <div class="oj-pre-grid" style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;margin-bottom:4px;">
                        <button type="button" class="oj-action-btn" id="btn-accepted_1st" onclick="selectAction('accepted_1st','accepted')">
                            <span>✅</span> Accepted 1st Filtration
                        </button>
                        <button type="button" class="oj-action-btn" id="btn-rejected_pre" onclick="selectAction('rejected_pre','rejected')">
                            <span>❌</span> Rejected
                        </button>
                    </div>

                    <div class="oj-reason-panel" id="rejectionPanel" style="display:none;">
                        <div class="oj-reason-label">Select rejection reason(s) <span style="color:#ef4444;">*</span></div>
                        <div class="oj-reason-grid">
                            @foreach(['Age','Motivation','English Level','Code Level'] as $reason)
                                <label class="oj-reason-item" id="reason-{{ \Illuminate\Support\Str::slug($reason) }}">
                                    <input type="checkbox" name="reasons[]" value="{{ $reason }}" onchange="toggleReason(this, 'reason-{{ \Illuminate\Support\Str::slug($reason) }}')">
                                    {{ $reason }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="oj-action-group-label" style="margin-top:16px;">Post-Interview</div>
                    <div class="oj-post-grid">
                        <button type="button" class="oj-post-btn" id="btn-accepted_final" onclick="selectAction('accepted_final','accepted')">
                            <span style="font-size:20px;">✅</span> Accepted Final List
                        </button>
                        <button type="button" class="oj-post-btn" id="btn-rejected_final" onclick="selectAction('rejected_final','rejected')">
                            <span style="font-size:20px;">❌</span> Rejected Final List
                        </button>
                        <button type="button" class="oj-post-btn" id="btn-waitlist" onclick="selectAction('waitlist','maybe')">
                            <span style="font-size:20px;">⏳</span> Waitlist
                        </button>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal" style="border-radius:8px;font-weight:600;">Cancel</button>
                    <button type="submit" class="oj-btn-primary oj-confirm-btn" id="confirmBtn" disabled style="border-radius:8px;">Confirm Action</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
var _selectedAction = null;
var _checkedReasons = 0;

function selectAction(id, type) {
    ['accepted_1st','rejected_pre','accepted_final','rejected_final','waitlist'].forEach(function(a) {
        var el = document.getElementById('btn-' + a);
        if (!el) return;
        el.classList.remove('selected-accepted', 'selected-rejected', 'selected-maybe');
    });
    var btn = document.getElementById('btn-' + id);
    if (btn) btn.classList.add('selected-' + type);

    _selectedAction = id;
    document.getElementById('hiddenResult').value = id;

    var panel = document.getElementById('rejectionPanel');
    if (id === 'rejected_pre') {
        panel.style.display = 'block';
    } else {
        panel.style.display = 'none';
        document.querySelectorAll('#rejectionPanel input[type=checkbox]').forEach(function(cb) {
            cb.checked = false;
            var lbl = cb.closest('label');
            if (lbl) lbl.classList.remove('checked');
        });
        _checkedReasons = 0;
    }
    updateConfirmBtn();
}

function toggleReason(cb, labelId) {
    var label = document.getElementById(labelId);
    if (cb.checked) { if (label) label.classList.add('checked'); _checkedReasons++; }
    else { if (label) label.classList.remove('checked'); _checkedReasons--; }
    updateConfirmBtn();
}

function updateConfirmBtn() {
    var ok = _selectedAction && (_selectedAction !== 'rejected_pre' || _checkedReasons > 0);
    document.getElementById('confirmBtn').disabled = !ok;
}

function switchTab(name) {
    ['personal','questionnaire','english','code'].forEach(function(p) {
        document.getElementById('pane-' + p).style.display = (p === name) ? 'block' : 'none';
        var tab = document.getElementById('tab-' + p);
        if (tab) tab.classList.toggle('active', p === name);
    });
}
</script>
@endsection
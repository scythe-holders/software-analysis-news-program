<!doctype html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>خبررسان — نمونه تعاملی سامانه ارسال خبر</title>
  <style>
    :root {
      --bg: #061619;
      --surface: #0d2225;
      --surface2: #10292c;
      --panel: #10282b;
      --panelHover: #17373a;
      --line: #214044;
      --faint: #17353a;
      --teal: #16a3aa;
      --teal2: #0c777e;
      --tealGlow: #2dc1c7;
      --text: #eff9f8;
      --muted: #8ca9ac;
      --muted2: #668488;
      --success: #48d5a0;
      --warning: #ffd078;
      --danger: #f47d86;
      --blue: #77c6ed;
      --radius: 18px;
    }

    * {
      box-sizing: border-box;
    }

    html,
    body {
      margin: 0;
      min-height: 100%;
      background: var(--bg);
      color: var(--text);
      font-family: "Vazirmatn", "Noto Sans Arabic", Tahoma, Arial, sans-serif;
      font-size: 14px;
    }

    body {
      background:
        radial-gradient(circle at 19% -22%, #0c3436 0, transparent 36%),
        var(--bg);
    }

    button,
    input,
    select,
    textarea {
      font: inherit;
    }

    button {
      cursor: pointer;
    }

    button:disabled {
      opacity: 0.5;
      cursor: not-allowed;
    }

    a {
      color: inherit;
      text-decoration: none;
    }

    .hidden {
      display: none !important;
    }

    .lucide {
      width: 18px;
      height: 18px;
      stroke: currentColor;
      stroke-width: 1.75;
      stroke-linecap: round;
      stroke-linejoin: round;
      fill: none;
      flex-shrink: 0;
    }

    .app {
      display: none;
      min-height: 100vh;
    }

    .app.active {
      display: block;
    }

    .sidebar {
      width: 255px;
      position: fixed;
      inset: 0 0 0 auto;
      background: #081b1e;
      border-left: 1px solid #17393d;
      padding: 22px 13px;
      display: flex;
      flex-direction: column;
      z-index: 9;
      overflow: auto;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 0 15px 22px;
      border-bottom: 1px solid #18363a;
      margin-bottom: 17px;
    }

    .brand-mark {
      width: 43px;
      height: 43px;
      display: grid;
      place-items: center;
      border-radius: 15px;
      background: linear-gradient(140deg, #116b71, #1aaeb5);
      box-shadow: 0 10px 30px #00858c33;
      color: white;
    }

    .brand-mark .lucide {
      width: 23px;
      height: 23px;
    }

    .brand h2 {
      margin: 0;
      font-size: 20px;
      line-height: 1.2;
    }

    .brand small {
      display: block;
      color: var(--muted);
      font-size: 10px;
      margin-top: 4px;
    }

    .nav-caption {
      color: #608589;
      font-size: 11px;
      margin: 18px 18px 9px;
    }

    .nav-item {
      display: flex;
      align-items: center;
      gap: 11px;
      padding: 12px 14px;
      margin: 3px 0;
      border: 1px solid transparent;
      border-radius: 13px;
      color: #a3bec0;
      transition: 0.18s;
      font-weight: 650;
      font-size: 12px;
      width: 100%;
      background: transparent;
      text-align: right;
    }

    .nav-item svg {
      width: 19px;
      height: 19px;
      color: #6ba3a8;
    }

    .nav-item.active,
    .nav-item:hover {
      background: #10343a;
      color: #f4ffff;
      border-color: #135459;
    }

    .nav-item.active svg {
      color: #59d9dd;
    }

    .nav-count {
      margin-right: auto;
      color: #fff;
      background: #d75259;
      border-radius: 20px;
      font-size: 10px;
      padding: 0 7px;
    }

    .sidebar-bottom {
      margin-top: auto;
      border-top: 1px solid #17383c;
      padding: 17px 8px 0;
    }

    .mini-profile {
      display: flex;
      gap: 10px;
      align-items: center;
      padding: 10px;
      background: #11282c;
      border: 1px solid #214044;
      border-radius: 12px;
    }

    .avatar {
      width: 37px;
      height: 37px;
      background: linear-gradient(130deg, #1baeb5, #11626a);
      border-radius: 12px;
      display: grid;
      place-items: center;
      font-weight: 800;
      color: #fff;
    }

    .mini-profile strong {
      display: block;
      font-size: 12px;
    }

    .mini-profile small {
      color: #8ca9ac;
      font-size: 10px;
    }

    .logout {
      display: flex;
      gap: 8px;
      align-items: center;
      color: #d0ebea;
      background: transparent;
      border: 0;
      padding: 12px 4px 3px;
    }

    .logout:hover {
      color: #f47d86;
    }

    .main {
      margin-right: 255px;
      padding: 29px clamp(22px, 4.2vw, 74px) 52px;
      max-width: 2000px;
    }

    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
      gap: 20px;
    }

    .topbar h1 {
      margin: 0;
      font-size: 23px;
      font-weight: 800;
    }

    .topbar p {
      color: var(--muted);
      margin: 6px 0 0;
      font-size: 12px;
    }

    .top-actions {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .square {
      height: 43px;
      width: 43px;
      border: 1px solid var(--line);
      background: var(--surface);
      border-radius: 13px;
      display: grid;
      place-items: center;
      color: #acc4c5;
    }

    .square:hover {
      background: var(--panelHover);
    }

    .user-chip {
      display: flex;
      align-items: center;
      gap: 9px;
      background: var(--surface);
      border: 1px solid var(--line);
      padding: 5px 7px 5px 15px;
      border-radius: 13px;
    }

    .user-chip .avatar {
      width: 30px;
      height: 30px;
      border-radius: 9px;
    }

    .user-chip span {
      font-size: 12px;
    }

    .button {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      border: 1px solid transparent;
      border-radius: 12px;
      padding: 11px 17px;
      font-weight: 750;
      font-size: 12px;
      transition: 0.18s;
      white-space: nowrap;
    }

    .button .lucide {
      width: 17px;
      height: 17px;
    }

    .button.primary {
      background: linear-gradient(120deg, #10868d, #18a4ac);
      color: white;
      box-shadow: 0 8px 20px #00858c30;
    }

    .button.primary:hover {
      filter: brightness(1.12);
    }

    .button.secondary {
      background: #132d31;
      color: #deefef;
      border-color: #254b4f;
    }

    .button.secondary:hover {
      background: #1c3b3f;
    }

    .button.ghost {
      color: #9fdee0;
      background: transparent;
      border-color: #2a6266;
    }

    .button.danger {
      background: #4a2028;
      color: #ffacb3;
      border-color: #813942;
    }

    .button.success {
      background: #164b3e;
      color: #65e6b8;
      border-color: #287258;
    }

    .button.small {
      padding: 8px 13px;
      font-size: 11px;
    }

    .hero {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 22px;
      background: linear-gradient(108deg, #103f43, #103033 56%, #0f3236);
      border: 1px solid #1a6468;
      border-radius: 20px;
      padding: 26px 28px;
      min-height: 136px;
      position: relative;
      overflow: hidden;
    }

    .hero:before {
      content: "";
      width: 310px;
      height: 310px;
      background: #27d4d51b;
      border-radius: 50%;
      position: absolute;
      left: -95px;
      top: -185px;
    }

    .hero h2 {
      margin: 0 0 6px;
      font-size: 18px;
    }

    .hero p {
      margin: 0;
      font-size: 12px;
      color: #a9c8c9;
      max-width: 720px;
      line-height: 2;
    }

    .hero .hero-content {
      position: relative;
    }

    .hero .hero-icon {
      width: 48px;
      height: 48px;
      border-radius: 15px;
      background: #16878e;
      display: grid;
      place-items: center;
      float: right;
      margin-left: 15px;
    }

    .hero .hero-icon svg {
      width: 23px;
      height: 23px;
    }

    .stats {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 14px;
      margin: 19px 0;
    }

    .stat {
      background: var(--surface);
      border: 1px solid var(--line);
      border-radius: 17px;
      padding: 18px 18px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      min-height: 102px;
    }

    .stat-label {
      font-size: 11px;
      color: var(--muted);
      font-weight: 650;
    }

    .stat strong {
      font-size: 28px;
      display: block;
      margin-top: 3px;
      line-height: 1.35;
    }

    .stat-icon {
      width: 47px;
      height: 47px;
      border-radius: 15px;
      display: grid;
      place-items: center;
      color: #68e4e7;
      background: #173b3e;
    }

    .stat-icon.blue {
      background: #1d3740;
      color: #80c5e7;
    }

    .stat-icon.green {
      background: #183b33;
      color: #53dba0;
    }

    .stat-icon.yellow {
      background: #3e3a23;
      color: #ffdc7f;
    }

    .two-col {
      display: grid;
      grid-template-columns: 1fr 1.12fr;
      gap: 18px;
    }

    .two-col.wide {
      grid-template-columns: 1.14fr 0.86fr;
    }

    .panel {
      background: var(--surface);
      border: 1px solid var(--line);
      border-radius: 19px;
      overflow: hidden;
    }

    .panel-header {
      border-bottom: 1px solid var(--line);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 18px 20px;
      min-height: 58px;
    }

    .panel-header h3 {
      margin: 0;
      font-size: 14px;
      display: flex;
      align-items: center;
      gap: 9px;
    }

    .panel-header h3 svg {
      color: #66bfc4;
      width: 16px;
      height: 16px;
    }

    .panel-header .view-link {
      background: none;
      border: 0;
      color: #85c5c9;
      font-size: 11px;
    }

    .panel-body {
      padding: 18px 20px;
    }

    .quick-card {
      width: 100%;
      background: linear-gradient(110deg, #12767e, #1895a0);
      color: white;
      border: 1px solid #168b94;
      border-radius: 15px;
      display: flex;
      align-items: center;
      gap: 15px;
      padding: 20px;
      text-align: right;
      margin-bottom: 12px;
      min-height: 110px;
    }

    .quick-card:last-child {
      margin-bottom: 0;
      background: #132f33;
      border-color: #234c50;
      min-height: 96px;
    }

    .quick-card .quick-icon {
      width: 42px;
      height: 42px;
      border-radius: 13px;
      background: #ffffff23;
      display: grid;
      place-items: center;
    }

    .quick-card strong {
      display: block;
      font-size: 14px;
    }

    .quick-card small {
      font-size: 10px;
      color: #c1ebeb;
      margin-top: 5px;
      display: block;
    }

    .quick-card .chev {
      margin-right: auto;
    }

    .feed-item {
      background: #132b2e;
      border: 1px solid transparent;
      border-radius: 13px;
      padding: 13px 15px;
      display: flex;
      gap: 12px;
      align-items: center;
      margin-bottom: 9px;
    }

    .feed-item:last-child {
      margin-bottom: 0;
    }

    .feed-icon {
      width: 37px;
      height: 37px;
      border-radius: 11px;
      background: #244348;
      display: grid;
      place-items: center;
      color: #a6dedc;
      flex-shrink: 0;
    }

    .feed-text {
      flex: 1;
      min-width: 0;
    }

    .feed-text strong {
      display: block;
      font-size: 12px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .feed-text small {
      display: block;
      color: var(--muted);
      font-size: 10px;
      margin-top: 5px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .feed-meta {
      color: #75999d;
      font-size: 10px;
    }

    .section-gap {
      margin-top: 18px;
    }

    .status {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      font-weight: 750;
      font-size: 10px;
      white-space: nowrap;
      padding: 6px 10px;
      border-radius: 99px;
      background: #293934;
      color: #b9d0c7;
    }

    .status:before {
      content: "";
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: currentColor;
    }

    .status.pending {
      background: #4e4024;
      color: #f9cf80;
    }

    .status.approved {
      background: #1b4338;
      color: #5adbad;
    }

    .status.changes_requested {
      background: #243c56;
      color: #86c8f5;
    }

    .status.rejected {
      background: #4b2930;
      color: #fda0a7;
    }

    .status.removed {
      background: #322d30;
      color: #b7a4a8;
    }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 17px;
    }

    .field {
      display: flex;
      flex-direction: column;
      gap: 9px;
    }

    .field.span2 {
      grid-column: 1/-1;
    }

    .field label {
      color: #bdd3d3;
      font-size: 12px;
      font-weight: 700;
    }

    .field label em {
      font-style: normal;
      color: #42c6ca;
    }

    .control {
      background: #0b1c20;
      border: 1px solid #25464b;
      border-radius: 12px;
      color: #ecf7f6;
      width: 100%;
      padding: 13px 15px;
      outline: 0;
      transition: 0.15s;
      min-height: 46px;
    }

    .control:focus {
      border-color: #27b5b9;
      box-shadow: 0 0 0 3px #168b8e25;
    }

    .control::placeholder {
      color: #68878b;
    }

    .control option {
      background: #0b1c20;
    }

    .textarea {
      resize: vertical;
      min-height: 145px;
      line-height: 2;
    }

    .hint {
      color: #6f9699;
      font-size: 11px;
      line-height: 1.8;
    }

    .upload-zone {
      padding: 26px;
      border: 1.5px dashed #38666a;
      background: #10282b;
      text-align: center;
      border-radius: 15px;
      cursor: pointer;
      transition: 0.15s;
    }

    .upload-zone:hover {
      border-color: #39b9bc;
      background: #133135;
    }

    .upload-zone svg {
      color: #5bd1d3;
      width: 29px;
      height: 29px;
    }

    .upload-zone strong {
      display: block;
      margin-top: 9px;
      font-size: 12px;
    }

    .upload-zone small {
      display: block;
      color: #85aaad;
      margin-top: 8px;
    }

    .file-names {
      font-size: 11px;
      color: #b2dddf;
      margin-top: 11px;
    }

    .form-actions {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-top: 23px;
      border-top: 1px solid var(--line);
      padding-top: 21px;
    }

    .info-card {
      background: #10343a;
      border: 1px solid #1d5359;
      border-radius: 13px;
      padding: 16px;
      color: #a2cace;
      line-height: 2;
      font-size: 12px;
    }

    .info-card strong {
      color: #e7ffff;
    }

    .table-wrap {
      overflow: auto;
    }

    .data-table {
      width: 100%;
      border-collapse: collapse;
      text-align: right;
      min-width: 660px;
    }

    .data-table thead {
      background: #132c2f;
    }

    .data-table th {
      padding: 16px;
      color: #93b7b8;
      font-size: 11px;
      font-weight: 700;
    }

    .data-table td {
      padding: 15px;
      color: #d5e8e7;
      border-top: 1px solid #214044;
      font-size: 11px;
    }

    .data-table tr:hover td {
      background: #10292d;
    }

    .data-table .title-cell {
      font-weight: 750;
      font-size: 12px;
    }

    .link-btn {
      border: 0;
      color: #61d3d9;
      background: transparent;
      padding: 6px 0;
      font-size: 11px;
      font-weight: 750;
    }

    .filters {
      display: flex;
      flex-wrap: wrap;
      gap: 9px;
      margin: 0 0 18px;
    }

    .filter {
      border: 1px solid #285156;
      background: #11282c;
      color: #97b9bb;
      padding: 8px 14px;
      border-radius: 10px;
      font-size: 11px;
    }

    .filter.active {
      background: #0e777c;
      color: white;
      border-color: #1da8b0;
    }

    .article-title {
      font-size: 21px;
      margin: 0 0 8px;
    }

    .article-meta {
      color: #8eaeb0;
      font-size: 11px;
      margin-bottom: 25px;
    }

    .article-body {
      line-height: 2.3;
      color: #d5e8e8;
      font-size: 13px;
      white-space: pre-line;
      min-height: 145px;
    }

    .review-media {
      background: #102f34;
      border: 1px dashed #377079;
      border-radius: 15px;
      padding: 25px;
      text-align: center;
      color: #b2ced0;
    }

    .review-media svg {
      width: 30px;
      height: 30px;
      color: #6bcdd0;
      margin-bottom: 5px;
    }

    .review-media p {
      font-size: 12px;
    }

    .review-stack {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .review-stack .button {
      width: 100%;
    }

    .program-cards {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 13px;
    }

    .program-card {
      background: #10292c;
      border: 1px solid #29484b;
      border-radius: 16px;
      padding: 19px;
      min-height: 160px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .program-card .program-symbol {
      width: 43px;
      height: 43px;
      border-radius: 12px;
      background: #17474a;
      display: grid;
      place-items: center;
      color: #54d1d0;
    }

    .program-card h3 {
      font-size: 14px;
      margin: 12px 0 3px;
    }

    .program-card p {
      font-size: 10px;
      color: #89a9ab;
      margin: 0;
    }

    .public-cards {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
    }

    .news-card {
      background: var(--surface);
      border: 1px solid var(--line);
      border-radius: 16px;
      overflow: hidden;
      cursor: pointer;
    }

    .news-card:hover {
      border-color: #3199a0;
    }

    .news-card .photo {
      height: 135px;
      display: grid;
      place-items: center;
      background:
        radial-gradient(circle at 30% 20%, #1c757c 0, transparent 55%),
        linear-gradient(120deg, #123c43, #10292d);
      color: #7bd0d1;
    }

    .news-card .photo svg {
      width: 45px;
      height: 45px;
      opacity: 0.6;
    }

    .news-card .copy {
      padding: 17px;
    }

    .news-card .copy .cat {
      font-size: 10px;
      color: #63d3d7;
    }

    .news-card h3 {
      font-size: 14px;
      margin: 8px 0 10px;
    }

    .news-card p {
      font-size: 11px;
      color: #92afb0;
      line-height: 2;
      min-height: 44px;
      margin: 0 0 15px;
    }

    .news-card .foot {
      display: flex;
      justify-content: space-between;
      color: #779da0;
      font-size: 10px;
    }

    .empty {
      padding: 45px 16px;
      text-align: center;
      color: #88a9ac;
    }

    .empty svg {
      width: 34px;
      height: 34px;
      color: #4ea4a7;
    }

    .empty strong {
      display: block;
      font-size: 13px;
      color: #b9d8d7;
      margin: 10px 0;
    }

    .toast {
      position: fixed;
      bottom: 24px;
      left: 28px;
      background: #195854;
      border: 1px solid #299f8d;
      color: #eafffb;
      padding: 13px 18px;
      border-radius: 12px;
      box-shadow: 0 12px 30px #0008;
      z-index: 100;
      max-width: 430px;
      animation: pop 0.2s ease;
      font-size: 12px;
    }

    @keyframes pop {
      from {
        opacity: 0;
        transform: translateY(10px);
      }

      to {
        opacity: 1;
        transform: none;
      }
    }

    .modal-backdrop {
      position: fixed;
      inset: 0;
      background: #031113ba;
      z-index: 30;
      display: grid;
      place-items: center;
      padding: 20px;
    }

    .modal {
      width: min(520px, 100%);
      background: #10272b;
      border: 1px solid #316368;
      border-radius: 19px;
      padding: 25px;
    }

    .modal h3 {
      margin: 0 0 12px;
      font-size: 18px;
    }

    .modal p {
      color: #9bb9bb;
      line-height: 1.9;
      font-size: 12px;
    }

    .modal .form-actions {
      margin-top: 16px;
    }

    .auth-wrap {
      min-height: 100vh;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0;
    }

    .auth-visual {
      background: linear-gradient(145deg, #0b3235, #0b2225 60%, #0b272a);
      border-left: 1px solid #23494c;
      position: relative;
      overflow: hidden;
      display: flex;
      justify-content: center;
      flex-direction: column;
      padding: clamp(40px, 8vw, 110px);
    }

    .auth-visual:before {
      content: "";
      position: absolute;
      border-radius: 50%;
      width: 470px;
      height: 470px;
      border: 1px solid #4caaa52c;
      left: -160px;
      top: -120px;
      box-shadow:
        0 0 0 75px #2daaad08,
        0 0 0 155px #2daaad06;
    }

    .auth-visual .brand-big {
      position: relative;
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .auth-visual .brand-big .brand-mark {
      width: 60px;
      height: 60px;
      border-radius: 18px;
    }

    .auth-visual .brand-big h2 {
      margin: 0;
      font-size: 28px;
    }

    .auth-visual h1 {
      position: relative;
      font-size: clamp(26px, 3vw, 42px);
      margin: 70px 0 15px;
      line-height: 1.9;
      max-width: 560px;
    }

    .auth-visual h1 span {
      color: #51d1d4;
    }

    .auth-visual p {
      position: relative;
      color: #9bc4c7;
      line-height: 2.4;
      font-size: 13px;
      max-width: 500px;
    }

    .auth-visual .auth-dashes {
      position: relative;
      display: flex;
      gap: 8px;
      margin-top: 50px;
    }

    .auth-dashes span {
      width: 28px;
      height: 6px;
      background: #175156;
      border-radius: 5px;
    }

    .auth-dashes span:first-child {
      background: #2bc1c5;
      width: 54px;
    }

    .auth-form-area {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 35px 24px;
    }

    .auth-form {
      width: min(445px, 100%);
    }

    .auth-form .eyebrow {
      color: #5dcbd0;
      font-weight: 800;
      font-size: 12px;
    }

    .auth-form h1 {
      font-size: 27px;
      margin: 10px 0 6px;
    }

    .auth-form .lead {
      color: #91b1b4;
      line-height: 2;
      font-size: 12px;
      margin: 0 0 35px;
    }

    .auth-form .field {
      margin-bottom: 19px;
    }

    .auth-form .button {
      width: 100%;
      min-height: 48px;
    }

    .auth-links {
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 12px;
      color: #8ca9aa;
      margin: 3px 0 26px;
    }

    .auth-links button {
      background: none;
      border: 0;
      color: #55cfd1;
      font-weight: 750;
    }

    .demo-account {
      margin-top: 27px;
      border-top: 1px solid #204247;
      padding-top: 21px;
    }

    .demo-account .caption {
      font-size: 11px;
      color: #8ca9ad;
      margin-bottom: 10px;
    }

    .demo-row {
      display: flex;
      gap: 9px;
    }

    .demo-row button {
      flex: 1;
      text-align: center;
      background: #10292c;
      border: 1px solid #2b5054;
      padding: 12px;
      border-radius: 10px;
      color: #d6eeee;
      font-size: 11px;
    }

    .demo-row button:hover {
      border-color: #39a3a8;
      background: #13363a;
    }

    .demo-row button strong {
      display: block;
      margin-top: 3px;
    }

    .plain-back {
      position: absolute;
      top: 25px;
      right: 27px;
      background: transparent;
      border: 1px solid #2b5257;
      border-radius: 11px;
      color: #c5e1e3;
      padding: 8px 13px;
    }

    .subheading {
      margin: 25px 0 15px;
      font-size: 14px;
    }

    .note {
      color: #8caaab;
      font-size: 12px;
      line-height: 2;
    }

    .notlogin {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .chart-bars {
      display: flex;
      align-items: end;
      justify-content: space-around;
      height: 160px;
      border-bottom: 1px solid #275058;
      padding: 15px 10px 0;
      gap: 12px;
    }

    .chart-bars .bar {
      width: 11%;
      max-width: 40px;
      background: linear-gradient(180deg, #28bdc0, #12646a);
      border-radius: 8px 8px 0 0;
    }

    .bar-labels {
      display: flex;
      justify-content: space-around;
      color: #71999c;
      font-size: 10px;
      margin-top: 12px;
    }

    .review-mini {
      display: flex;
      gap: 12px;
      justify-content: space-between;
      align-items: center;
      background: #133034;
      border-radius: 12px;
      padding: 13px;
      margin-bottom: 9px;
    }

    .review-mini:last-child {
      margin-bottom: 0;
    }

    .review-mini strong {
      font-size: 12px;
    }

    .review-mini p {
      font-size: 10px;
      color: #86a9ac;
      margin: 5px 0 0;
    }

    .review-mini>div:first-child {
      min-width: 0;
    }

    .review-mini .button {
      flex-shrink: 0;
    }

    .muted {
      color: var(--muted);
    }

    .footnote {
      margin-top: 28px;
      color: #5f8589;
      font-size: 10px;
      text-align: center;
    }

    @media (max-width: 1200px) {
      .main {
        padding: 25px;
      }

      .program-cards {
        grid-template-columns: repeat(2, 1fr);
      }

      .public-cards {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 970px) {
      .sidebar {
        width: 74px;
        padding: 15px 8px;
      }

      .sidebar .brand h2,
      .sidebar .brand small,
      .sidebar .nav-label,
      .sidebar .nav-caption,
      .sidebar .nav-count,
      .sidebar-bottom,
      .brand {
        display: none !important;
      }

      .sidebar .nav-item {
        justify-content: center;
        padding: 12px 7px;
      }

      .main {
        margin-right: 74px;
      }

      .stats {
        grid-template-columns: repeat(2, 1fr);
      }

      .two-col,
      .two-col.wide {
        grid-template-columns: 1fr;
      }

      .auth-wrap {
        grid-template-columns: 1fr;
      }

      .auth-visual {
        display: none;
      }
    }

    @media (max-width: 600px) {
      .sidebar {
        width: 61px;
      }

      .main {
        margin-right: 61px;
        padding: 22px 13px;
      }

      .topbar {
        align-items: flex-start;
      }

      .topbar h1 {
        font-size: 19px;
      }

      .topbar p {
        display: none;
      }

      .user-chip span {
        display: none;
      }

      .hero {
        flex-direction: column;
        align-items: stretch;
        padding: 18px;
      }

      .stats {
        gap: 8px;
      }

      .stat {
        padding: 12px;
        min-height: 80px;
      }

      .stat strong {
        font-size: 23px;
      }

      .stat-icon {
        width: 36px;
        height: 36px;
      }

      .form-grid,
      .program-cards,
      .public-cards {
        grid-template-columns: 1fr;
      }

      .field.span2 {
        grid-column: 1;
      }

      .panel-header {
        padding: 15px;
      }

      .panel-body {
        padding: 14px;
      }

      .top-actions .square {
        display: none;
      }
    }
  </style>
</head>

<body>
  <div id="auth" class="auth-wrap"></div>
  <div id="app" class="app">
    <aside id="sidebar" class="sidebar"></aside>
    <main id="main" class="main"></main>
  </div>
  <div id="overlay"></div>
  <div id="toast-region"></div>
  <script>
    (() => {
      "use strict";
      function getCookie(name) {

        const cookie = document.cookie
          .split('; ')
          .find(row => row.startsWith(name + '='));

        return cookie
          ? decodeURIComponent(cookie.substring(name.length + 1))
          : null;
      }


      async function apiRequest(endpoint, options = {}) {

        const method = options.method || 'GET';

        const headers = {
          'Accept': 'application/json'
        };

        // Obtain Laravel's CSRF cookie before changing data.
        if (!['GET', 'HEAD', 'OPTIONS'].includes(method)) {

          await fetch('/sanctum/csrf-cookie', {
            credentials: 'same-origin'
          });

          const token = getCookie('XSRF-TOKEN');

          if (token) {
            headers['X-XSRF-TOKEN'] = token;
          }
        }

        let body;

        if (options.body instanceof FormData) {

          body = options.body;

        } else if (options.body !== undefined) {

          headers['Content-Type'] = 'application/json';

          body = JSON.stringify(options.body);

        }

        const response = await fetch(`/api/${endpoint}`, {

          method,

          credentials: 'same-origin',

          headers,

          body

        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {

          throw new Error(
            result.message || `Request failed: ${response.status}`
          );

        }

        return result;
      }
      async function loadPublicData() {

        try {

          const [programData, newsData] = await Promise.all([

            apiGet('programs'),

            apiGet('public/news')

          ]);

          programs = programData;
          publicNews = newsData;

          render();

        } catch (error) {

          console.error(error);

          toast(error.message);

        }

      }
      async function apiGet(endpoint) {

        const response = await fetch(`/api/${endpoint}`, {
          method: 'GET',
          headers: {
            'Accept': 'application/json'
          }
        });

        const result = await response.json();

        if (!response.ok) {
          throw new Error(result.message || 'API request failed');
        }

        // Supports ordinary arrays and Laravel paginated responses.
        return Array.isArray(result) ? result : result.data;
      }
      const icons = {
        home: '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/>',
        send: '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
        folder:
          '<path d="M3 7a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
        file: '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/>',
        shield:
          '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/>',
        users:
          '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
        bell: '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>',
        chev: '<path d="m9 18 6-6-6-6"/>',
        arrow: '<path d="M5 12h14M12 5l7 7-7 7"/>',
        check: '<path d="M20 6 9 17l-5-5"/>',
        cross: '<path d="M18 6 6 18M6 6l12 12"/>',
        clock: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        upload: '<path d="M12 16V4M7 9l5-5 5 5"/><path d="M4 17v3h16v-3"/>',
        edit: '<path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L9 17l-4 1 1-4Z"/>',
        eye: '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
        logout:
          '<path d="M10 17l5-5-5-5M15 12H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>',
        settings:
          '<path d="M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z"/><path d="M3 12h2m14 0h2M12 3v2m0 14v2M5.6 5.6l1.4 1.4m10 10 1.4 1.4M18.4 5.6 17 7m-10 10-1.4 1.4"/>',
        image:
          '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/>',
        news: '<path d="M4 4h16v16H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/><path d="M7 8h6M7 12h6M16 8h2M16 12h2M7 16h11"/>',
        filter: '<path d="M4 7h16M7 12h10M10 17h4"/>',
        refresh:
          '<path d="M20 7v5h-5M4 17v-5h5"/><path d="M6 9a7 7 0 0 1 12-2l2 5M4 12l2 5a7 7 0 0 0 12-2"/>',
        trash:
          '<path d="M3 6h18M8 6V4h8v2M5 6l1 15h12l1-15M10 10v7M14 10v7"/>',
        search: '<circle cx="10.5" cy="10.5" r="7.5"/><path d="m16 16 5 5"/>',
        chart: '<path d="M3 20V4M3 20h18M8 17V9M13 17V5M18 17v-7"/>',
        menu: '<path d="M4 7h16M4 12h16M4 17h16"/>',
        mail: '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m2 6 10 8 10-8"/>',
        save: '<path d="M5 3h12l4 4v14H3V3z"/><path d="M7 3v7h10V3M7 21v-8h10v8"/>',
        sun: '<circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
        globe:
          '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c5 5 5 13 0 18M12 3c-5 5-5 13 0 18"/>',
        lock: '<rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
        badge:
          '<path d="M12 2 15 8l7 .9-5 5 1.2 7.1-6.2-3.3-6.2 3.3L7 13.9l-5-5L9 8z"/>',
      };
      const I = (n) =>
        `<svg class="lucide" viewBox="0 0 24 24" aria-hidden="true">${icons[n] || icons.file}</svg>`;
      let programs = [];
      let publicNews =[];
      const initialReports = [];
      const usersDefault = [];
      let reports = read("khabarrasan_reports_v1", initialReports),
        users = read("khabarrasan_users_v1", usersDefault),
        session = read("khabarrasan_session_v1", null),
        page = session
          ? session.role === "admin"
            ? "admin"
            : "dashboard"
          : "login",
        reportFilter = "all",
        reviewingId = null,
        editingId = null,
        publicFilter = "all",
        uploadFiles = [];
      function read(key, fallback) {
        try {
          const val = localStorage.getItem(key);
          return val === null ? structuredClone(fallback) : JSON.parse(val);
        } catch (e) {
          return JSON.parse(JSON.stringify(fallback));
        }
      }
      function persist() {
        localStorage.setItem(
          "khabarrasan_reports_v1",
          JSON.stringify(reports),
        );
        localStorage.setItem("khabarrasan_users_v1", JSON.stringify(users));
        localStorage.setItem(
          "khabarrasan_session_v1",
          JSON.stringify(session),
        );
      }
      function safe(s) {
        return String(s ?? "").replace(
          /[&<>"']/g,
          (c) =>
            ({
              "&": "&amp;",
              "<": "&lt;",
              ">": "&gt;",
              '"': "&quot;",
              "'": "&#39;",
            })[c],
        );
      }
      function status(t) {
        let map = {
          pending: ["pending", "در انتظار بررسی"],
          approved: ["approved", "منتشر شده"],
          rejected: ["rejected", "رد شده"],
          changes_requested: ["changes_requested", "نیاز به اصلاح"],
          removed: ["removed", "حذف شده"],
        };
        const [cls, label] = map[t] || map.pending;
        return `<span class="status ${cls}">${label}</span>`;
      }
      function pName(id) {
        return programs.find((x) => x.id === Number(id))?.name || "نامشخص";
      }
      function dateNow() {
        return new Intl.DateTimeFormat("fa-IR", {
          year: "numeric",
          month: "2-digit",
          day: "2-digit",
        }).format(new Date());
      }
      function toast(msg) {
        document.getElementById("toast-region").innerHTML =
          `<div class="toast">${I("check")} ${safe(msg)}</div>`;
        setTimeout(() => {
          document.getElementById("toast-region").innerHTML = "";
        }, 3200);
      }
      function go(next) {
        page = next;
        scrollTo(0, 0);
        render();
      }
      function setSession(role) {
        session =
          role === "admin"
            ? { ...users.find((u) => u.role === "admin"), role: "admin" }
            : { ...users.find((u) => u.id === 2), role: "user" };
        persist();
        go(role === "admin" ? "admin" : "dashboard");
        toast("به نمونه تعاملی خوش آمدید");
      }
      function navBtn(route, label, icon, badge = "") {
        return `<button class="nav-item ${page === route ? "active" : ""}" data-go="${route}">${I(icon)}<span class="nav-label">${label}</span>${badge ? `<span class="nav-count">${badge}</span>` : ""}</button>`;
      }
      function renderSidebar() {
        if (!session) {
          document.getElementById("sidebar").innerHTML =
            `<div class="brand"><div class="brand-mark">${I("news")}</div><div><h2>خبررسان</h2><small>سامانه مردمی اخبار</small></div></div><div class="nav-caption">صفحه عمومی</div>${navBtn("public", "اخبار منتشرشده", "globe")}<div class="sidebar-bottom"><button class="button primary" data-go="login">ورود / ثبت‌نام</button></div>`;
          return;
        }
        const pending = reports.filter(
          (r) => r.status === "pending" && !r.deleted_at,
        ).length;
        document.getElementById("sidebar").innerHTML =
          `<div class="brand"><div class="brand-mark">${I("news")}</div><div><h2>خبررسان</h2><small>سامانه ارسال و انتشار خبر</small></div></div><div class="nav-caption">منوی اصلی</div>${navBtn(session.role === "admin" ? "admin" : "dashboard", "داشبورد", "home")}${navBtn("submit", "ارسال خبر جدید", "send")}${navBtn("reports", "آثار و درخواست‌های من", "folder")}${navBtn("public", "اخبار منتشرشده", "globe")}<div class="nav-caption">مدیریت و تنظیمات</div>${session.role === "admin" ? navBtn("admin", "مدیریت خبرها", "shield", pending) + navBtn("users", "مدیریت کاربران", "users") : ""}${navBtn("programs", "برنامه‌ها و بخش‌ها", "menu")}<div class="sidebar-bottom"><div class="mini-profile"><span class="avatar">${session.role === "admin" ? "م" : "س"}</span><div><strong>${safe(session.name)}</strong><small>${session.role === "admin" ? "مدیر سامانه" : "کاربر ثبت‌نام‌شده"}</small></div></div><button class="logout" id="logout">${I("logout")} خروج از حساب</button></div>`;
      }
      function header(title, sub, extra = "") {
        return `<header class="topbar"><div><h1>${title}</h1><p>${sub}</p></div><div class="top-actions">${extra}${session ? `<button class="square" title="اعلان‌ها" id="show-notifications">${I("bell")}</button><div class="user-chip"><span class="avatar">${session.role === "admin" ? "م" : "س"}</span><span>${safe(session.name)}</span></div>` : `<button class="button primary" data-go="login">${I("lock")} ورود / ثبت‌نام</button>`}</div></header>`;
      }
      function stat(label, value, icon, cls = "") {
        return `<div class="stat"><div><div class="stat-label">${label}</div><strong>${value}</strong></div><div class="stat-icon ${cls}">${I(icon)}</div></div>`;
      }
      function newsrow(r) {
        return `<div class="feed-item"><div class="feed-icon">${I("file")}</div><div class="feed-text"><strong>${safe(r.title)}</strong><small>${pName(r.program_id)} • ${safe(r.author)} • ${safe(r.created_at)}</small></div>${status(r.status)}</div>`;
      }
      function userDashboard() {
        const mine = reports.filter(
          (r) => r.user_id === session.id && !r.deleted_at,
        );
        const myApproved = mine.filter((r) => r.status === "approved").length;
        return `${header("داشبورد", "خوش آمدید! از اینجا خبرهای خود را ارسال و پیگیری کنید.")}<div class="hero"><div class="hero-content"><span class="hero-icon">${I("send")}</span><h2>صدای شهر خود باشید</h2><p>اتفاقات مهم اطراف خود را ثبت کنید، تصاویر را بارگذاری کنید و پس از تأیید مدیر، خبر شما برای همه منتشر می‌شود.</p></div><button class="button primary" data-go="submit">${I("send")} شروع ارسال خبر</button></div><div class="stats">${stat("گزارش‌های من", mine.length, "file")}${stat("منتشر شده", myApproved, "check", "green")}${stat("در انتظار بررسی", mine.filter((r) => r.status === "pending").length, "clock", "yellow")}${stat("نیازمند اصلاح", mine.filter((r) => r.status === "changes_requested").length, "edit", "blue")}</div><div class="two-col wide"><section class="panel"><div class="panel-header"><h3>${I("news")} آخرین درخواست‌های من</h3><button class="view-link" data-go="reports">مشاهده همه ←</button></div><div class="panel-body">${mine.length ? mine.slice(0, 4).map(newsrow).join("") : empty("هنوز خبری ثبت نشده است.")}</div></section><section class="panel"><div class="panel-header"><h3>${I("send")} دسترسی سریع</h3></div><div class="panel-body"><button class="quick-card" data-go="submit"><span class="quick-icon">${I("upload")}</span><span><strong>ارسال خبر</strong><small>خبر، عکس یا ویدیوی تازه ثبت کنید</small></span><span class="chev">${I("chev")}</span></button><button class="quick-card" data-go="reports"><span class="quick-icon">${I("clock")}</span><span><strong>پیگیری آثار من</strong><small>نتیجه بررسی و درخواست اصلاح را ببینید</small></span><span class="chev">${I("chev")}</span></button></div></section></div><div class="two-col section-gap"><section class="panel"><div class="panel-header"><h3>${I("bell")} تازه‌ترین اطلاعیه‌ها</h3><button class="view-link" data-go="public">بیشتر</button></div><div class="panel-body">${["خبرهای شما پس از بررسی و تأیید منتشر می‌شوند.", "هنگام ارسال خبر، عنوان و توضیحات دقیق بنویسید.", "در صورت درخواست اصلاح، خبر را ویرایش و دوباره ارسال کنید."].map((x) => `<div class="feed-item"><div class="feed-icon">${I("bell")}</div><div class="feed-text"><strong>${x}</strong></div></div>`).join("")}</div></section><section class="panel"><div class="panel-header"><h3>${I("chart")} مراحل انتشار خبر</h3></div><div class="panel-body"><div class="info-card">۱. انتخاب بخش خبری و ارسال گزارش<br/>۲. بررسی توسط مدیر<br/>۳. تأیید و انتشار، یا بازگشت برای اصلاح<br/>۴. مشاهده خبر در صفحه عمومی</div></div></section></div>`;
      }
      function adminDashboard() {
        const pending = reports.filter(
          (r) => r.status === "pending" && !r.deleted_at,
        ),
          approved = reports.filter(
            (r) => r.status === "approved" && !r.deleted_at,
          );
        return `${header("داشبورد مدیریت", "بررسی درخواست‌ها، مدیریت کاربران و انتشار خبرها.")}<div class="hero"><div class="hero-content"><span class="hero-icon">${I("shield")}</span><h2>مرکز مدیریت محتوای خبری</h2><p>خبرهای تازه را بررسی کنید، اصلاح بخواهید، خبر را تأیید یا رد کنید و حساب‌های مدیر را مدیریت کنید.</p></div><button class="button primary" data-go="reports">${I("file")} همه درخواست‌ها</button></div><div class="stats">${stat("کل گزارش‌ها", reports.length, "news")}${stat("در انتظار بررسی", pending.length, "clock", "yellow")}${stat("خبرهای منتشر شده", approved.length, "check", "green")}${stat("کاربران فعال", users.length, "users", "blue")}</div><div class="two-col wide"><section class="panel"><div class="panel-header"><h3>${I("shield")} صف بررسی خبرها</h3><button class="view-link" data-go="reports">همه خبرها ←</button></div><div class="panel-body">${pending.length
          ? pending
            .slice(0, 4)
            .map(
              (r) =>
                `<div class="review-mini"><div><strong>${safe(r.title)}</strong><p>${safe(r.author)} • ${pName(r.program_id)} • ${safe(r.created_at)}</p></div><button class="button small secondary" data-review="${r.id}">بررسی ${I("chev")}</button></div>`,
            )
            .join("")
          : empty("خبر جدیدی در صف بررسی نیست.")
          }</div></section><section class="panel"><div class="panel-header"><h3>${I("chart")} وضعیت انتشار خبرها</h3></div><div class="panel-body"><div class="chart-bars">${[45, 74, 56, 93, 64, 83, 77].map((v, i) => `<div class="bar" style="height:${v}%"></div>`).join("")}</div><div class="bar-labels"><span>شنبه</span><span>یک‌شنبه</span><span>دوشنبه</span><span>سه‌شنبه</span><span>چهارشنبه</span><span>پنج‌شنبه</span><span>جمعه</span></div><p class="hint" style="margin-top:15px">نمودار نمونه برای نمایش ظاهر داشبورد است، نه آمار واقعی سامانه.</p></div></section></div><div class="two-col section-gap"><section class="panel"><div class="panel-header"><h3>${I("users")} مدیریت کاربران</h3></div><div class="panel-body"><div class="info-card"><strong>انتخاب مدیر از کاربران موجود</strong><br/>در بخش مدیریت کاربران، نقش هر کاربر را به «مدیر» تغییر دهید. حساب جدیدی لازم نیست.</div><div style="margin-top:12px"><button class="button secondary" data-go="users">${I("users")} مشاهده کاربران</button></div></div></section><section class="panel"><div class="panel-header"><h3>${I("globe")} تازه‌ترین خبرهای منتشر شده</h3></div><div class="panel-body">${approved.slice(0, 3).map(newsrow).join("") || empty("هنوز خبر منتشرشده‌ای وجود ندارد.")}</div></section></div>`;
      }
      function empty(msg) {
        return `<div class="empty">${I("file")}<strong>${msg}</strong></div>`;
      }
      function submitPage() {
        const old = editingId
          ? reports.find(
            (r) => r.id === editingId && r.user_id === session.id,
          )
          : null;
        return `${header(old ? "ویرایش و ارسال مجدد" : "ارسال خبر جدید", old ? "اصلاحات خواسته‌شده را اعمال و خبر را دوباره ارسال کنید." : "خبر خود را در یکی از بخش‌های خبری ثبت کنید.")}<div class="two-col wide"><section class="panel"><div class="panel-header"><h3>${I("edit")} اطلاعات گزارش</h3></div><div class="panel-body"><form id="submit-form"><div class="form-grid"><div class="field span2"><label>عنوان خبر <em>*</em></label><input class="control" name="title" placeholder="مثلاً: برگزاری جشنواره ورزشی در شهر" required maxlength="200" value="${safe(old?.title || "")}"/></div><div class="field"><label>بخش خبری <em>*</em></label><select class="control" name="program_id" required><option value="">انتخاب بخش خبری</option>${programs.map((p) => `<option value="${p.id}" ${old?.program_id === p.id ? "selected" : ""}>${p.name}</option>`).join("")}</select></div><div class="field"><label>نام نویسنده</label><input class="control" value="${safe(session.name)}" disabled/></div><div class="field span2"><label>متن و توضیحات خبر <em>*</em></label><textarea class="control textarea" name="summary" required minlength="20" placeholder="شرح کامل خبر، زمان، مکان و منبع اطلاعات را وارد کنید...">${safe(old?.summary || "")}</textarea><div class="hint">برای بررسی سریع‌تر، اطلاعات دقیق و قابل استناد بنویسید.</div></div><div class="field span2"><label>عکس یا ویدیوی پیوست (اختیاری)</label><label class="upload-zone" for="media-input">${I("upload")}<strong>برای انتخاب فایل کلیک کنید</strong><small>فرمت‌های پیشنهادی: JPG، PNG، MP4 — فقط نمایش نمونه، بدون آپلود واقعی</small><span id="file-names" class="file-names">${old?.files?.length ? "فایل‌های قبلی: " + old.files.map(safe).join("، ") : ""}</span></label><input type="file" id="media-input" accept="image/*,video/*" multiple style="display:none"/></div></div><div class="form-actions"><button class="button secondary" type="button" data-go="reports">انصراف</button><button class="button primary" type="submit">${I("send")} ${old ? "ارسال مجدد برای بررسی" : "ثبت و ارسال خبر"}</button></div></form></div></section><div><section class="panel"><div class="panel-header"><h3>${I("file")} راهنمای ارسال</h3></div><div class="panel-body"><div class="info-card"><strong>بعد از ثبت خبر چه اتفاقی می‌افتد؟</strong><br/>خبر با وضعیت «در انتظار بررسی» ذخیره می‌شود. مدیر می‌تواند خبر را تأیید، رد یا برای اصلاح برگرداند. فقط خبرهای تأییدشده در سایت عمومی نمایش داده می‌شوند.</div><h3 class="subheading">قوانین کوتاه ارسال</h3><p class="note">• عنوان روشن و دقیق بنویسید.<br/>• از انتشار اطلاعات نادرست خودداری کنید.<br/>• عکس‌ها و ویدیوهای مرتبط ضمیمه کنید.<br/>• برای اصلاحات، بخش «آثار من» را بررسی کنید.</p></div></section>${old?.feedback ? `<section class="panel section-gap"><div class="panel-header"><h3>${I("edit")} پیام مدیر</h3></div><div class="panel-body"><div class="info-card">${safe(old.feedback)}</div></div></section>` : ""}</div></div>`;
      }
      function reportsPage() {
        const admin = session.role === "admin",
          list = reports
            .filter(
              (r) => !r.deleted_at && (admin || r.user_id === session.id),
            )
            .filter(
              (r) => reportFilter === "all" || r.status === reportFilter,
            );
        return `${header(admin ? "گزارش‌های ارسالی" : "آثار و درخواست‌های من", admin ? "تمامی خبرهای ثبت‌شده و وضعیت بررسی آن‌ها." : "پیگیری گزارش‌ها، مشاهده بازخورد مدیر و اصلاح خبرها.", `<button class="button primary" data-go="submit">${I("send")} خبر جدید</button>`)}<section class="panel"><div class="panel-header"><h3>${I("filter")} فیلتر گزارش‌ها</h3></div><div class="panel-body"><div class="filters">${[
          ["all", "همه"],
          ["pending", "در انتظار بررسی"],
          ["changes_requested", "نیاز به اصلاح"],
          ["approved", "منتشر شده"],
          ["rejected", "رد شده"],
        ]
          .map(
            ([key, label]) =>
              `<button class="filter ${reportFilter === key ? "active" : ""}" data-filter="${key}">${label}</button>`,
          )
          .join(
            "",
          )}</div><div class="table-wrap"><table class="data-table"><thead><tr><th>شناسه</th><th>عنوان خبر</th><th>بخش</th>${admin ? "<th>ارسال‌کننده</th>" : ""}<th>تاریخ</th><th>وضعیت</th><th>عملیات</th></tr></thead><tbody>${list.map((r) => `<tr><td>#${r.id}</td><td class="title-cell">${safe(r.title)}</td><td>${pName(r.program_id)}</td>${admin ? `<td>${safe(r.author)}</td>` : ""}<td>${safe(r.created_at)}</td><td>${status(r.status)}</td><td><button class="link-btn" data-review="${r.id}">${admin ? "بررسی / مشاهده" : r.status === "changes_requested" ? "اصلاح خبر" : "مشاهده"} ←</button></td></tr>`).join("") || `<tr><td colspan="7">${empty("گزارشی با این وضعیت پیدا نشد.")}</td></tr>`}</tbody></table></div></div></section>`;
      }
      function reviewPage() {
        const r = reports.find((r) => r.id === reviewingId);
        if (!r) return reportsPage();
        const admin = session?.role === "admin",
          my = !!session && r.user_id === session.id;
        return `${header(admin ? "بررسی خبر" : "جزئیات خبر", `شناسه خبر #${r.id} • ${pName(r.program_id)}`, `<button class="button secondary" data-go="reports">${I("arrow")} بازگشت</button>`)}<div class="two-col wide"><section class="panel"><div class="panel-header"><h3>${I("news")} متن خبر</h3>${status(r.status)}</div><div class="panel-body"><h2 class="article-title">${safe(r.title)}</h2><div class="article-meta">${I("users")} ${safe(r.author)} &nbsp; • &nbsp; ${pName(r.program_id)} &nbsp; • &nbsp; ${safe(r.created_at)}</div><p class="article-body">${safe(r.summary)}</p><div class="review-media">${I("image")}<p>${r.files.length ? `پیوست‌ها: ${r.files.map(safe).join("، ")}` : "این خبر فایل پیوست ندارد."}</p><small>در نسخه نمونه، فایل‌ها در سرور ذخیره نمی‌شوند.</small></div>${r.feedback ? `<h3 class="subheading">بازخورد مدیر</h3><div class="info-card">${safe(r.feedback)}</div>` : ""}</div></section><div><section class="panel"><div class="panel-header"><h3>${I(admin ? "shield" : "clock")} ${admin ? "تصمیم مدیر" : "وضعیت بررسی"}</h3></div><div class="panel-body"><p class="note">${admin ? "خبر را بررسی کنید. انتخاب هر تصمیم وضعیت آن را تغییر می‌دهد." : "این بخش نتیجه آخرین بررسی خبر شما را نشان می‌دهد."}</p>${admin ? `<label class="field"><label>توضیح برای نویسنده</label><textarea class="control textarea" id="admin-feedback" placeholder="علت رد شدن یا مواردی که باید اصلاح شوند...">${safe(r.feedback || "")}</textarea></label><div class="review-stack" style="margin-top:17px"><button class="button success" data-decision="approved">${I("check")} تأیید و انتشار خبر</button><button class="button secondary" data-decision="changes_requested">${I("edit")} بازگشت برای اصلاح</button><button class="button danger" data-decision="rejected">${I("cross")} رد درخواست</button>${r.status === "approved" ? `<button class="button danger" data-decision="removed">${I("trash")} حذف از نمایش عمومی</button>` : ""}</div>` : my && r.status === "changes_requested" ? `<button class="button primary" id="edit-report">${I("edit")} ویرایش و ارسال مجدد</button>` : `<div class="info-card">وضعیت فعلی: ${status(r.status)}<br/>${r.status === "approved" ? "این خبر در صفحه عمومی قابل مشاهده است." : r.status === "pending" ? "خبر شما در صف بررسی مدیر قرار دارد." : r.status === "rejected" ? "این خبر منتشر نمی‌شود." : "از قسمت آثار من می‌توانید وضعیت را پیگیری کنید."}</div>`}</div></section></div></div>`;
      }
      function programsPage() {

        return `
        ${header(
          "بخش‌های خبری",
          "برای ارسال خبر یکی از این برنامه‌ها را انتخاب کنید."
        )}

        <div class="program-cards">

            ${programs.map(p => `

                <div class="program-card">

                    <div class="program-symbol">
                        ${I("news")}
                    </div>

                    <div>
                        <h3>${safe(p.name)}</h3>
                        <p>${safe(p.description ?? p.desc ?? '')}</p>
                    </div>

                    <button class="link-btn" data-go="submit">
                        ارسال خبر در این بخش ←
                    </button>

                </div>

            `).join("")}

        </div>
    `;
      }
      function publicPage() {

        const list = publicNews.filter(r =>
          publicFilter === "all" ||
          Number(r.program_id) === Number(publicFilter)
        );

        return `
        ${header(
          "اخبار منتشرشده",
          "خبرهای تأییدشده، قابل مشاهده برای تمام بازدیدکنندگان."
        )}

        <div class="filters">

            ${[
            ["all", "همه خبرها"],
            ...programs.map(p => [String(p.id), p.name])
          ].map(([k, l]) => `

                <button
                    class="filter ${publicFilter === k ? "active" : ""}"
                    data-publicfilter="${k}"
                >
                    ${safe(l)}
                </button>

            `).join("")}

        </div>

        <div class="public-cards">

            ${list.map(r => `

                <article class="news-card">

                    <div class="photo">
                        ${I("news")}
                    </div>

                    <div class="copy">

                        <span class="cat">
                            ${safe(pName(r.program_id))}
                        </span>

                        <h3>${safe(r.title)}</h3>

                        <p>${safe(r.summary)}</p>

                        <div class="foot">
                            <span>${safe(r.author ?? r.user?.name ?? '')}</span>
                            <span>${safe(r.published_at ?? '')}</span>
                        </div>

                    </div>

                </article>

            `).join("") || empty("هنوز خبری منتشر نشده است.")}

        </div>
    `;
      }
      function usersPage() {
        return `${header("مدیریت کاربران", "مدیران از میان کاربران موجود انتخاب می‌شوند.")}<section class="panel"><div class="panel-header"><h3>${I("users")} حساب‌های کاربری</h3></div><div class="panel-body"><div class="info-card" style="margin-bottom:17px">
        <strong>مدل پیشنهادی:</strong>
         همه افراد در جدول USERS هستند. مقدار فیلد <code>role</code> تعیین می‌کند حساب «کاربر» است یا «مدیر». این تغییر فقط باید توسط مدیر مجاز انجام شود.</div><div class="table-wrap"><table class="data-table"><thead><tr><th>شناسه</th>
         <th>نام</th><th>نام کاربری</th>
         <th>ایمیل</th><th>نقش</th>
         <th>عملیات</th>
         </tr>
         </thead>
         <tbody>
         ${users.map((u) => `<tr><td>#${u.id}</td><td class="title-cell">
        ${safe(u.name)}</td><td dir="ltr" style="text-align:right">
        ${safe(u.username)}</td><td dir="ltr" style="text-align:right">
        ${safe(u.email)}</td><td>${u.role === "admin" ? '<span class="status approved">مدیر</span>' : '<span class="status pending">کاربر</span>'}</td><td>${u.id === 1 ? '<span class="muted">مدیر اصلی</span>' : `<button class="button small secondary" data-promote="${u.id}">
        ${u.role === "admin" ? "تبدیل به کاربر" : "انتخاب به عنوان مدیر"}</button>`}</td></tr>`).join("")}</tbody></table>
        </div>
        </div>
        </section>`;
      }
      function authPage() {
        const reg = page === "register";
        document.getElementById("app").classList.remove("active");
        document.getElementById("auth").classList.remove("hidden");
        document.getElementById("auth").innerHTML =
          `<section class="auth-visual"><div class="brand-big"><span class="brand-mark">${I("news")}</span><div><h2>خبررسان</h2><small style="color:#9bbabb">سامانه مردمی ارسال و انتشار خبر</small></div></div><h1>هر خبر، <span>یک صدا</span><br/>برای دیده‌شدن شهر شماست.</h1>
          <p>خبرهای خود را در بخش‌های مختلف ثبت کنید، وضعیت بررسی را دنبال کنید و در ساخت یک رسانه مردمی سهیم باشید.</p><div class="auth-dashes"><span></span><span></span><span></span></div>
          <div style="position:absolute;bottom:35px;color:#669193;font-size:11px">نمونه تعاملی آموزشی — طراحی مطابق مرجع ارسالی</div></section><section class="auth-form-area"><div class="auth-form"><div class="eyebrow">
          ${reg ? "ایجاد حساب جدید" : "ورود به سامانه"}</div><h1>${reg ? "به جمع خبرنگاران بپیوندید" : "خوش آمدید 👋"}</h1><p class="lead">
          ${reg ? "برای ارسال خبر یک حساب کاربری ایجاد کنید." : "برای ورود به داشبورد، اطلاعات حساب خود را وارد کنید."}</p><form id="${reg ? "register-form" : "login-form"}">
          ${reg ? `<div class="field"><label>نام و نام خانوادگی</label><input name="name" class="control" required placeholder="نام کامل"/></div><div class="field"><label>نام کاربری</label><input name="username" class="control" required placeholder="نام کاربری یکتا"/></div>` : ""}<div class="field"><label>
          ${reg ? "ایمیل" : "ایمیل یا نام کاربری"}</label><input name="email" class="control" required placeholder="${reg ? "you@example.com" : "user@demo.test"}" dir="ltr" style="text-align:right"/></div><div class="field"><label>رمز عبور</label><input type="password" name="password" class="control" required minlength="4" placeholder="••••••••" dir="ltr" style="text-align:right"/></div>
          <button class="button primary" type="submit">
          ${I(reg ? "users" : "lock")}
          ${reg ? "ساخت حساب کاربری" : "ورود به داشبورد"}</button></form><div class="auth-links" style="margin-top:22px"><span>
          ${reg ? "قبلاً ثبت‌نام کرده‌اید؟" : "حساب کاربری ندارید؟"}</span><button data-go="${reg ? "login" : "register"}">
          ${reg ? "ورود" : "ثبت‌نام"}</button></div><button class="button secondary" style="margin-top:12px" type="button" data-go="public">${I("globe")} مشاهده اخبار بدون ورود</button><div class="demo-account"><div class="caption">ورود سریع برای امتحان نمونه — بدون نیاز به سرور</div>
          <div class="demo-row"><button data-demo="user">
          ${I("users")}<strong>دموی کاربر</strong></button><button data-demo="admin">${I("shield")}<strong>دموی مدیر</strong></button></div></div><div class="footnote">این فقط یک پروتوتایپ فرانت‌اند است و احراز هویت واقعی ندارد.</div></div></section>`;
      }
      function render() {
        if (
          page === "login" ||
          page === "register" ||
          (!session && page !== "public" && page !== "review")
        ) {
          authPage();
          return;
        }
        document.getElementById("auth").classList.add("hidden");
        document.getElementById("app").classList.add("active");
        renderSidebar();
        const view = (
          {
            dashboard: userDashboard,
            admin: adminDashboard,
            submit: submitPage,
            reports: reportsPage,
            review: reviewPage,
            programs: programsPage,
            public: publicPage,
            users: usersPage,
          }[page] || userDashboard
        )();
        document.getElementById("main").innerHTML = view;
      }
      function modal(title, desc, buttons) {
        document.getElementById("overlay").innerHTML =
          `<div class="modal-backdrop"><div class="modal"><h3>${title}</h3><p>${desc}</p><div class="form-actions">${buttons}</div></div></div>`;
      }
      function closeModal() {
        document.getElementById("overlay").innerHTML = "";
      }
      function recordDecision(choice) {
        const r = reports.find((x) => x.id === reviewingId);
        if (!r) return;
        const feedback =
          document.getElementById("admin-feedback")?.value.trim() || "";
        if (["changes_requested", "rejected"].includes(choice) && !feedback) {
          toast("لطفاً دلیل تصمیم را در قسمت توضیحات وارد کنید.");
          return;
        }
        r.feedback = feedback;
        r.status = choice;
        if (choice === "approved") r.published_at = dateNow();
        if (choice === "removed") r.deleted_at = dateNow();
        persist();
        go("admin");
        toast(
          choice === "approved"
            ? "خبر با موفقیت منتشر شد."
            : choice === "changes_requested"
              ? "خبر برای اصلاح به کاربر برگردانده شد."
              : choice === "rejected"
                ? "درخواست رد شد."
                : "خبر از نمایش عمومی حذف شد.",
        );
      }
      document.addEventListener("click", (e) => {
        const btn = e.target.closest(
          "[data-go],[data-demo],[data-review],[data-filter],[data-publicfilter],[data-decision],[data-promote],#logout,#edit-report,#show-notifications,#confirm-action,#close-modal",
        );
        if (!btn) return;
        if (btn.dataset.go) {
          if (btn.dataset.go === "submit") editingId = null;
          go(btn.dataset.go);
          return;
        }
        if (btn.dataset.demo) {
          setSession(btn.dataset.demo);
          return;
        }
        if (btn.dataset.review) {
          reviewingId = Number(btn.dataset.review);
          go("review");
          return;
        }
        if (btn.dataset.filter) {
          reportFilter = btn.dataset.filter;
          render();
          return;
        }
        if (btn.dataset.publicfilter) {
          publicFilter = btn.dataset.publicfilter;
          render();
          return;
        }
        if (btn.dataset.decision) {
          recordDecision(btn.dataset.decision);
          return;
        }
        if (btn.dataset.promote) {
          const u = users.find((x) => x.id === Number(btn.dataset.promote));
          if (!u || u.id === 1) return;
          const next = u.role === "admin" ? "user" : "admin";
          modal(
            "تغییر نقش کاربر",
            `آیا می‌خواهید نقش «${safe(u.name)}» را به «${next === "admin" ? "مدیر" : "کاربر"}» تغییر دهید؟`,
            `<button class="button secondary" id="close-modal">انصراف</button><button class="button primary" id="confirm-action" data-id="${u.id}" data-role="${next}">تأیید تغییر نقش</button>`,
          );
          return;
        }
        if (btn.id === "confirm-action") {
          const u = users.find((x) => x.id === Number(btn.dataset.id));
          if (u) {
            u.role = btn.dataset.role;
            persist();
          }
          closeModal();
          render();
          toast("نقش کاربر با موفقیت تغییر کرد.");
          return;
        }
        if (btn.id === "close-modal") {
          closeModal();
          return;
        }
        if (btn.id === "logout") {
          session = null;
          persist();
          go("login");
          return;
        }
        if (btn.id === "edit-report") {
          editingId = reviewingId;
          go("submit");
          return;
        }
        if (btn.id === "show-notifications") {
          toast("در این نمونه، اعلان‌ها نمایشی هستند.");
          return;
        }
      });
      document.addEventListener("change", (e) => {
        if (e.target.id === "media-input") {
          uploadFiles = Array.from(e.target.files || []).map((f) => f.name);
          document.getElementById("file-names").textContent =
            uploadFiles.join("، ") || "فایلی انتخاب نشده است.";
        }
      });
      document.addEventListener("submit", async (e) => {
        if (e.target.id === "login-form") {

          e.preventDefault();

          const data = new FormData(e.target);

          try {

            await apiRequest('login', {

              method: 'POST',

              body: {
                email: data.get('email'),
                password: data.get('password')
              }

            });

            session = await apiRequest('me');

            page = session.role === 'admin'
              ? 'admin'
              : 'dashboard';

            render();

            toast("ورود موفقیت‌آمیز بود");

          } catch (error) {

            toast(error.message);

          }

        }
        if (e.target.id === "register-form") {

          e.preventDefault();

          const data = new FormData(e.target);

          try {

            const result = await apiRequest('register', {
              method: 'POST',

              body: {
                name: data.get('name'),
                username: data.get('username'),
                email: data.get('email'),
                password: data.get('password')
              }
            });

            toast("Registration successful!");

            go("login");

          } catch (error) {

            toast(error.message);

          }

          return;
        }
        if (e.target.id === "submit-form") {
          e.preventDefault();
          const data = new FormData(e.target),
            title = String(data.get("title") || "").trim(),
            summary = String(data.get("summary") || "").trim(),
            program_id = Number(data.get("program_id"));
          if (title.length < 4 || summary.length < 20 || !program_id) {
            toast("عنوان و متن کامل خبر را وارد کنید.");
            return;
          }
          if (editingId) {
            const r = reports.find(
              (x) => x.id === editingId && x.user_id === session.id,
            );
            if (!r || r.status !== "changes_requested") {
              toast("این خبر در وضعیت قابل ویرایش نیست.");
              return;
            }
            Object.assign(r, {
              title,
              summary,
              program_id,
              status: "pending",
              feedback: "",
              files: [...new Set([...r.files, ...uploadFiles])],
              published_at: null,
            });
            editingId = null;
          } else {
            reports.unshift({
              id: Math.max(1208, ...reports.map((x) => x.id)) + 1,
              title,
              summary,
              program_id,
              user_id: session.id,
              author: session.name,
              status: "pending",
              feedback: "",
              published_at: null,
              deleted_at: null,
              created_at: dateNow(),
              files: uploadFiles,
            });
          }
          uploadFiles = [];
          persist();
          go("reports");
          toast("خبر با موفقیت در صف بررسی قرار گرفت.");
          return;
        }
      });
      loadPublicData();
    })();
  </script>
</body>

</html>
<?php
if ($_SESSION["windowsize"] >= 500) {

  $header = '
    <div class="header1">
      <div class="logo">鉄道模型で遊ぼう</div>
      <a class="x-link" href="https://x.com/engarumrhall" target="_blank" rel="noopener noreferrer" aria-label="遠軽鉄道模型館のX（Twitter）">
        <svg viewBox="0 0 24 24" aria-hidden="true">
          <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817-5.967 6.817H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231 5.45-6.231Zm-1.161 17.52h1.833L7.084 4.126H5.117L17.083 19.77Z"/>
        </svg>
      </a>
    </div>

    ';

  $css .= '
        .header1{
          position: relative;
          display: flex;
          align-items: center;
          width: 100%;
          min-height: 40px;
        }

        .logo {
          font-size: 30px;
          position: absolute;
          left: 50%;
          transform: translateX(-50%);
          white-space: nowrap;
          margin: 0;
        }

        .x-link {
          display: inline-flex;
          align-items: center;
          justify-content: center;
          margin-left: auto;
          width: 32px;
          height: 32px;
          color: #000;
        }

        .x-link svg {
          width: 24px;
          height: 24px;
          fill: currentColor;
        }
        ';
} else {
  $header = '
 <!-- ヘッダーロゴ -->
        <div class="header1">
          <div class="logo">鉄道模型で遊ぼう</div>
          <a class="x-link" href="https://x.com/engarumrhall" target="_blank" rel="noopener noreferrer" aria-label="遠軽鉄道模型館のX（Twitter）">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817-5.967 6.817H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231 5.45-6.231Zm-1.161 17.52h1.833L7.084 4.126H5.117L17.083 19.77Z"/>
            </svg>
          </a>
        </div>
    ';

  $css .= '
    .header1 {
      position: relative;
      display: flex;
      align-items: center;
      width: 100%;
      min-height: 40px;
    }

    .logo {
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      white-space: nowrap;
      margin: 0;
    }

    .x-link {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-left: auto;
      width: 32px;
      height: 32px;
      color: #000;
    }

    .x-link svg {
      width: 24px;
      height: 24px;
      fill: currentColor;
    }
    ';
}

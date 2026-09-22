<style>
    .home-body {
        margin: 0;
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        background: #f3f4f6;
        color: #111827;
        line-height: 1.5;
    }

    .home-header {
        background: #1f2937;
        color: #ffffff;
        padding: 56px 24px 44px;
        text-align: center;
    }

    .home-header .nav {
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 34px;
    }

    .home-header .nav a {
        color: #cbd5e1;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
    }

    .home-header .nav a:hover {
        color: #ffffff;
    }

    .home-header h1 {
        margin: 0 0 8px;
        font-size: 38px;
    }

    .home-header p.tagline {
        margin: 0 auto 28px;
        max-width: 620px;
        color: #9ca3af;
        font-size: 16px;
    }

    .home-header .cta {
        display: inline-block;
        padding: 12px 26px;
        border: none;
        border-radius: 999px;
        background: #2563eb;
        color: #ffffff;
        text-decoration: none;
        font-weight: 600;
        margin: 0 6px 8px;
    }

    .home-header .cta.secondary {
        background: rgba(255, 255, 255, 0.12);
    }

    .home-header .cta:hover {
        opacity: 0.92;
    }

    .home-main {
        max-width: 1100px;
        margin: 0 auto;
        padding: 40px 24px 64px;
    }

    .home-section {
        margin-bottom: 48px;
    }

    .home-section-head {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .home-section-head h2 {
        margin: 0;
        font-size: 24px;
    }

    .home-section-head .link-all {
        color: #2563eb;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
    }

    .home-section-head .link-all:hover {
        text-decoration: underline;
    }

    .grid-products {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
    }

    .grid-articles {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
    }

    .card-prod {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 18px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .card-prod .prod-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 8px;
    }

    .card-prod h3 {
        margin: 0;
        font-size: 16px;
    }

    .card-prod .badge-cat {
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 12px;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .card-prod p.desc {
        margin: 0;
        font-size: 14px;
        color: #6b7280;
        flex: 1;
    }

    .card-prod .prod-foot {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 8px;
    }

    .card-prod .price {
        font-size: 18px;
        font-weight: 700;
        color: #2563eb;
    }

    .card-prod .stock {
        font-size: 12px;
        color: #6b7280;
    }

    .card-prod .stock.out {
        color: #dc2626;
        font-weight: 600;
    }

    .card-art {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 18px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .card-art .art-meta {
        font-size: 12px;
        color: #6b7280;
    }

    .card-art h3 {
        margin: 0;
        font-size: 17px;
        line-height: 1.35;
    }

    .card-art p.desc {
        margin: 0;
        font-size: 14px;
        color: #6b7280;
        flex: 1;
    }

    .empty {
        padding: 40px 20px;
        background: #ffffff;
        border: 1px dashed #d1d5db;
        border-radius: 14px;
        text-align: center;
        color: #6b7280;
    }

    .home-footer {
        background: #111827;
        color: #9ca3af;
        text-align: center;
        padding: 22px 24px;
        font-size: 13px;
    }

    .pagination {
        display: flex;
        gap: 6px;
        justify-content: center;
        margin-top: 24px;
        flex-wrap: wrap;
    }

    .pagination .page {
        padding: 7px 13px;
        border-radius: 8px;
        text-decoration: none;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        color: #374151;
        font-size: 14px;
    }

    .pagination .page:hover {
        border-color: #2563eb;
        color: #2563eb;
    }

    .pagination .page.active {
        background: #2563eb;
        border-color: #2563eb;
        color: #ffffff;
        font-weight: 600;
    }

    .pagination .page.disabled {
        color: #9ca3af;
        cursor: not-allowed;
    }

    @media (max-width: 960px) {
        .grid-products {
            grid-template-columns: repeat(2, 1fr);
        }

        .grid-articles {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 560px) {
        .grid-products,
        .grid-articles {
            grid-template-columns: 1fr;
        }
    }
</style>
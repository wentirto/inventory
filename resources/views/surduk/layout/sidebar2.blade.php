<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ url('/') }}" class="app-brand-link gap-2">
            <span class="app-brand-logo demo"><img src="{{ asset('assets/img/icon.png') }}" width="25" height="30"
                    viewBox="0 0 38 20" alt="Logo"></span>
            <span class="app-brand-text demo menu-text fw-semibold ms-2">GIK VISION</span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M8.47365 11.7183C8.11707 12.0749 8.11707 12.6531 8.47365 13.0097L12.071 16.607C12.4615 16.9975 12.4615 17.6305 12.071 18.021C11.6805 18.4115 11.0475 18.4115 10.657 18.021L5.83009 13.1941C5.37164 12.7356 5.37164 11.9924 5.83009 11.5339L10.657 6.707C11.0475 6.31653 11.6805 6.31653 12.071 6.707C12.4615 7.09747 12.4615 7.73053 12.071 8.121L8.47365 11.7183Z"
                    fill-opacity="0.9" />
                <path
                    d="M14.3584 11.8336C14.0654 12.1266 14.0654 12.6014 14.3584 12.8944L18.071 16.607C18.4615 16.9975 18.4615 17.6305 18.071 18.021C17.6805 18.4115 17.0475 18.4115 16.657 18.021L11.6819 13.0459C11.3053 12.6693 11.3053 12.0587 11.6819 11.6821L16.657 6.707C17.0475 6.31653 17.6805 6.31653 18.071 6.707C18.4615 7.09747 18.4615 7.73053 18.071 8.121L14.3584 11.8336Z"
                    fill-opacity="0.4" />
            </svg>
        </a>
    </div>
    <div class="menu-inner-shadow"></div>
    <ul class="menu-inner py-1">
        <li class="menu-item">
            <a href="{{ route('index') }}" class="menu-link">
                <i class="menu-icon tf-icons ri-home-smile-line"></i>
                <div data-i18n="Dashboards">Dashboards</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ri-database-line"></i>
                <div data-i18n="Layouts">Warehouse</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="{{ route('addproduct') }}" class="menu-link">
                        <div data-i18n="Collapsed menu">Add Inventory</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('damagedproduct') }}" class="menu-link">
                        <div data-i18n="Collapsed menu">Add Damaged Item</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('listproduct') }}" class="menu-link">
                        <div data-i18n="Content navbar">List Inventory</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ri-download-2-line"></i>
                <div data-i18n="Front Pages">SPH</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="{{ route('addsph') }}" class="menu-link">
                        <div data-i18n="Landing">Add SPH</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('listsph') }}" class="menu-link">
                        <div data-i18n="Payment">List SPH</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ri-upload-2-line"></i>
                <div data-i18n="Add PO">PO</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="{{ route('addpo') }}" class="menu-link">
                        <div data-i18n="Add PO Customer">Add PO</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('listpo') }}" class="menu-link">
                        <div data-i18n="List PO Customer">List PO</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ri-file-list-3-line"></i>
                <div data-i18n="Invice">Invoices</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="{{ route('addinvoice') }}" class="menu-link">
                        <div data-i18n="Add Invoice">Create Invoice</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item active open">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ri-team-line"></i>
                <div data-i18n="Vendor">Latter Of Support</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item active open">
                    <a href="{{ route ('listlattersupport') }}" class="menu-link">
                        <div data-i18n="Latter Of Support">Latter Of Support</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ri-team-line"></i>
                <div data-i18n="Vendor">BAST</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="{{ route ('listbast') }}" class="menu-link">
                        <div data-i18n="BAST">BAST</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item">
            @if (auth()->user()->role == 'Super Admin')
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons ri-settings-4-line"></i>
                    <div data-i18n="Setting">Settings</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="{{ route('adduser') }}" class="menu-link">
                            <div data-i18n="Add User">Add User</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('listuser') }}" class="menu-link">
                            <div data-i18n="List User">List User</div>
                        </a>
                    </li>
                </ul>
            @endif
        </li>
    </ul>
</aside>

<div class="vertical-menu">
    <div data-simplebar class="h-100">
        <div id="sidebar-menu">
            <ul class="metismenu list-unstyled" id="side-menu">

                <li>
                    <a href="{{ route('post.index') }}">
                        <i class="mdi mdi-home-outline"></i>
                        <span>Home</span>
                    </a>
                </li>
                
                

                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i class="mdi mdi-form-textarea"></i>
                        <span data-key="t-authentication">Form </span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li>
                            <a href="{{ route('categories.index') }}">
                                <i data-feather="chevron-right"></i>
                                <span>Form Categories</span>
                            </a>
                        </li>

                        

                    </ul>
                </li>
               

            </ul>
        </div>
    </div>
</div>
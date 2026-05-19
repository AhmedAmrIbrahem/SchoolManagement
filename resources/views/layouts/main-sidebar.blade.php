<div class="container-fluid">
    <div class="row">
        <!-- Left Sidebar start-->
        <div class="side-menu-fixed">


            @if (auth('web')->check())
                @include('layouts.main_sidebar.admin_main_sidebar')
            @endif

            @if (auth('student')->check())
                    @include('layouts.main_sidebar.student_main_sidebar')
                @endif

            @if (auth('teacher')->check())
                    @include('layouts.main_sidebar.teacher_main_sidebar')
            @endif

            @if (auth('parent')->check())
                    @include('layouts.main_sidebar.parent_main_sidebar')
            @endif


        </div>

        <!-- Left Sidebar End-->

        <!--=================================

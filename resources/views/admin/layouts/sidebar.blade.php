<style>
    .nav hr {
        margin: 1px;
    }
</style>
<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="position-sticky pt-3 mb-3 sidebar-sticky">
      <ul class="nav flex-column">
        <li class="nav-item">
          <a class="nav-link {{ Request::is('admin') ? 'active' : '' }}" aria-current="page" href="/admin">
            <span data-feather="home" class="align-text-bottom"></span>
            Dashboard
          </a>
        </li>
        @can('admin')
        <hr>
        @endcan
        <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/articles*') ? 'active' : '' }}" href="/admin/articles">
                <span data-feather="file-text" class="align-text-bottom"></span>
            Article
            </a>
        </li>

        @can('admin')
        <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/services*') ? 'active' : '' }}" href="/admin/services">
                <span data-feather="archive" class="align-text-bottom"></span>
            Service
            </a>
        </li>

        {{-- <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/merchandises*') ? 'active' : '' }}" href="#">
                <span data-feather="shopping-bag" class="align-text-bottom"></span>
            Merchandise
            </a>
        </li> --}}

        
        {{-- <hr>
        <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/dates*') ? 'active' : '' }}" href="#">
                <span data-feather="calendar" class="align-text-bottom"></span>
            Agenda
            </a>
        </li> --}}
        <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/teams*') ? 'active' : '' }}" href="/admin/teams">
                <span data-feather="user" class="align-text-bottom"></span>
            Team
            </a>
        </li>
        {{-- <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/dates*') ? 'active' : '' }}" href="/admin/dates">
                <span data-feather="calendar" class="align-text-bottom"></span>
            Agenda
            </a>
        </li> --}}
        <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/qnas*') ? 'active' : '' }}" href="/admin/qnas">
                <span data-feather="help-circle" class="align-text-bottom"></span>
            Q&A
            </a>
        </li>
        <hr>
        
        <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/orders*') ? 'active' : '' }}" href="/admin/orders">
                <span data-feather="pie-chart" class="align-text-bottom"></span>
            Order
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/sponsorships*') ? 'active' : '' }}" href="/admin/sponsorships">
                <span data-feather="tag" class="align-text-bottom"></span>
            Sponsorship
            </a>
        </li>
        <hr>


        {{-- <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/comments*') ? 'active' : '' }}" href="#">
                <span data-feather="message-circle" class="align-text-bottom"></span>
            Comment
            </a>
        </li>
        <hr> --}}
        @can('special')
        <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/customers*') ? 'active' : '' }}" href="/admin/customers">
                <span data-feather="paperclip" class="align-text-bottom"></span>
            Customer
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/users*') ? 'active' : '' }}" href="/admin/users">
                <span data-feather="message-circle" class="align-text-bottom"></span>
            User
            </a>
        </li>
        <hr>
        @endcan
        {{-- <div class="nav-item accordion accordion-flush" id="accordionFlushExample">
            <div class="accordion-item">
              <h2 class="accordion-header" id="flush-heading">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse" aria-expanded="false" aria-controls="flush-collapse">
                  More Menus
                </button>
              </h2>
              <div id="flush-collapse" class="accordion-collapse collapse">
                <ul class="accordion-body">
                    <li><a class="nav-link accordion-link" href="admin/contact">Contact</a></li>
                    <li><a class="nav-link accordion-link" href="channel">Channel</a></li>
                    <li><a class="nav-link accordion-link" href="social">Social Media</a></li>
                </ul>
              </div>
            </div>
        </div> --}}
        @endcan
      </ul>
      {{-- <span class="text-center"></span> --}}
    </div>
  </nav>
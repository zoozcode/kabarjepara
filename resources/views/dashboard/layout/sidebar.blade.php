        <div
          class="sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary"
        >
          <div
            class="offcanvas-md offcanvas-end bg-body-tertiary"
            tabindex="-1"
            id="sidebarMenu"
            aria-labelledby="sidebarMenuLabel"
          >
            <div class="offcanvas-header">
              <h5 class="offcanvas-title" id="sidebarMenuLabel">
                WPU BLOG
              </h5>
              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="offcanvas"
                data-bs-target="#sidebarMenu"
                aria-label="Close"
              ></button>
            </div>
            <div
              class="offcanvas-body d-md-flex flex-column p-0 pt-lg-3 overflow-y-auto"
            >
              <ul class="nav flex-column">
                <li class="nav-item">
                  <a
                    class="nav-link d-flex align-items-center gap-2 active"
                    aria-current="page"
                    href="/dashboard"
                  >
                    <svg class="bi" aria-hidden="true">
                      <use xlink:href="#house-fill"></use>
                    </svg>
                    Dashboard
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link d-flex align-items-center gap-2" href="/dashboard/posts">
                    <svg class="bi" aria-hidden="true">
                      <use xlink:href="#file-earmark"></use>
                    </svg>
                    My Posts
                  </a>
                </li>
                <li class="nav-item">
                  
                  <form action="logout" method="post" class="nav-link d-flex align-items-center gap-2">
                @csrf
                <svg class="bi" aria-hidden="true">
                      <use xlink:href="#file-earmark"></use>
                    </svg>
                <button type="submit" class="dropdown-item">logout</button>
              </form>
                </li>
              </ul>
            

              @can('admin')
                  
              <h6 class="sidebar-heading d-flex -justify-content-between align-items center px-3 mt-4 mb-1 text-muted">
                <span>Administrator</span>
              </h6>
              <ul class="nav flex-column">
                <li class="nav-item">
                  <a class="nav-link d-flex align-items-center gap-2" href="/dashboard/kategories">
                    <svg class="bi" aria-hidden="true">
                      <use xlink:href="#file-earmark"></use>
                    </svg>
                    Kategories
                  </a>
                </li>
              </ul>
              @endcan 
              
            </div>
          </div>
        </div>
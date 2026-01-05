<form role="search" method="get" class="search-form" action="<?php echo home_url('/'); ?>">
    <div class="search-group">
        <input type="search" class="form-control"
               placeholder="Search"
               value="<?php echo get_search_query(); ?>"
               name="s" /><i class="icon search" aria-hidden="true"></i>
            <!-- <button class="btn" type="button" aria-label="Search">
                <i class="icon search" aria-hidden="true"></i>
            </button> -->
    </div>
</form>

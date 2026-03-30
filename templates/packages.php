<?php
/*
Template Name: Packages
*/
?>
<?php get_header(); ?>
<div class="absolute top-0 right-0 lg:-right-[200px] xl:-right-[240px] w-auto -z-[10]">
  <img width="909" height="673" class="min-w-[909] h-[673px] relative hidden lg:block" src="<?php echo get_template_directory_uri(); ?>/assets/ornaments/packages.png" />
  <img width="393" height="494" class="min-w-[393px] h-[494px] relative lg:hidden" src="<?php echo get_template_directory_uri(); ?>/assets/ornaments/packages-mobile.png" />

</div>
<div class="grid lg:grid-cols-3 gap-[30px]">
  <?php $photography = get_field('photography');
  $videography = get_field('videography'); $family = get_field('family_sessions'); $photoandvideo = get_field('Photo_and_video'); ?>
  <div class="rounded-[20px] bg-white pt-[10px] px-[10px] pb-[30px] drop-shadow-md w-full text-center flex flex-col justify-between">
    <div class="">
      <div class="bg-[#F7F4F2] rounded-[20px] overflow-hidden text-center pb-5">
        <img class="h-[151px] object-cover w-full" height="151" width="310" src="<?php echo $photography['cover_image']['url']; ?>"/>
        <h3 class="text-[#A07A5A] text-lg uppercase font-bold mt-[18px] leading-[21px]"><?php echo $photography['title']; ?></h3>
        <p class="text-sm capitalize mt-2 leading-[17px]"><?php echo $photography['subtitle']; ?></p>
      </div>
      <div class="pt-5 pb-[30px] px-[30px] flex flex-col justify-between">
        <div>
          <p class="text-sm"><?php echo $photography['caption']; ?></p>
          <div class="bg-[#F7F4F2] px-5 py-[15px] rounded-[20px] flex mt-[15px]">
            <div class="w-[56px] h-[56px] inline-flex items-center justify-center min-w-[56px] rounded-2xl bg-[#F99FBB]">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M8 2V5" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M16 2V5" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M16 3.5C19.33 3.68 21 4.95 21 9.65V15.83C21 19.95 20 22.01 15 22.01H9C4 22.01 3 19.95 3 15.83V9.65C3 4.95 4.67 3.69 8 3.5H16Z" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M20.75 17.5996H3.25" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M12 8.25C10.77 8.25 9.73 8.92 9.73 10.22C9.73 10.84 10.02 11.31 10.46 11.61C9.85 11.97 9.5 12.55 9.5 13.23C9.5 14.47 10.45 15.24 12 15.24C13.54 15.24 14.5 14.47 14.5 13.23C14.5 12.55 14.15 11.96 13.53 11.61C13.98 11.3 14.26 10.84 14.26 10.22C14.26 8.92 13.23 8.25 12 8.25ZM12 11.09C11.48 11.09 11.1 10.78 11.1 10.29C11.1 9.79 11.48 9.5 12 9.5C12.52 9.5 12.9 9.79 12.9 10.29C12.9 10.78 12.52 11.09 12 11.09ZM12 14C11.34 14 10.86 13.67 10.86 13.07C10.86 12.47 11.34 12.15 12 12.15C12.66 12.15 13.14 12.48 13.14 13.07C13.14 13.67 12.66 14 12 14Z" fill="black"/>
              </svg>

            </div>
            <div class="text-left pl-3">
              <p class="text-[13px] leading-[15px]">Single-day package starts at</p>
              <h4 class="mt-[4px] text-xl font-bold leading-6"><?php echo $photography['single_day_price']; ?></h4>
            </div>
          </div>
          <div class="bg-[#F7F4F2] px-5 py-[15px] rounded-[20px] flex mt-[15px]">
            <div class="w-[56px] h-[56px] inline-flex items-center justify-center min-w-[56px] rounded-2xl bg-[#F99FBB]">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M8 2V5" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M16 2V5" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M3.5 9.08984H20.5" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M22 19C22 19.75 21.79 20.46 21.42 21.06C20.73 22.22 19.46 23 18 23C16.99 23 16.07 22.63 15.37 22C15.06 21.74 14.79 21.42 14.58 21.06C14.21 20.46 14 19.75 14 19C14 16.79 15.79 15 18 15C19.2 15 20.27 15.53 21 16.36C21.62 17.07 22 17.99 22 19Z" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M16.4395 18.9995L17.4295 19.9895L19.5594 18.0195" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M21 8.5V16.36C20.27 15.53 19.2 15 18 15C15.79 15 14 16.79 14 19C14 19.75 14.21 20.46 14.58 21.06C14.79 21.42 15.06 21.74 15.37 22H8C4.5 22 3 20 3 17V8.5C3 5.5 4.5 3.5 8 3.5H16C19.5 3.5 21 5.5 21 8.5Z" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M11.9945 13.6992H12.0035" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M8.29529 13.6992H8.30427" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M8.29529 16.6992H8.30427" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>

            </div>
            <div class="text-left pl-3">
              <p class="text-[13px] leading-[15px]">Multi-day package starts at</p>
              <h4 class="mt-[4px] text-xl font-bold leading-6"><?php echo $photography['multi_day_price']; ?></h4>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="px-[30px]">
          <a href="<?php echo $photography['cta_link']; ?>" class="w-full h-11 px-5 py-3.5 rounded border text-black hover:bg-black hover:text-white border-black justify-center items-center gap-2.5 inline-flex">
            <span class="text-xs font-bold uppercase tracking-wider">Let’s Talk</span>
          </a>
          <p class="text-center text-black text-xs font-normal italic mt-4">
          <?php echo $photography['price_update_caption']; ?>
          </p>
    </div>
  </div>
  <div class="rounded-[20px] bg-white p-[10px] drop-shadow-md w-full text-center pt-[10px] px-[10px] pb-[30px] flex flex-col justify-between">
    <div>
      <div class="bg-[#F7F4F2] rounded-[20px] overflow-hidden text-center pb-5">
        <img class="h-[151px] object-cover w-full" height="151" width="310" src="<?php echo $videography['cover_image']['url']; ?>"/>
        <h3 class="text-[#A07A5A] text-lg uppercase font-bold mt-[18px] leading-[21px]"><?php echo $videography['title']; ?></h3>
        <p class="text-sm capitalize mt-2 leading-[17px]"><?php echo $videography['subtitle']; ?></p>
      </div>
      <div class="pt-5 pb-[30px] px-[30px] flex flex-col justify-between">
        <div>
          <p class="text-sm"><?php echo $videography['caption']; ?></p>
          <div class="bg-[#F7F4F2] px-5 py-[15px] rounded-[20px] flex mt-[15px]">
            <div class="w-[56px] h-[56px] inline-flex items-center justify-center min-w-[56px] rounded-2xl bg-[#F99FBB]">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M8 2V5" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M16 2V5" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M16 3.5C19.33 3.68 21 4.95 21 9.65V15.83C21 19.95 20 22.01 15 22.01H9C4 22.01 3 19.95 3 15.83V9.65C3 4.95 4.67 3.69 8 3.5H16Z" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M20.75 17.5996H3.25" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M12 8.25C10.77 8.25 9.73 8.92 9.73 10.22C9.73 10.84 10.02 11.31 10.46 11.61C9.85 11.97 9.5 12.55 9.5 13.23C9.5 14.47 10.45 15.24 12 15.24C13.54 15.24 14.5 14.47 14.5 13.23C14.5 12.55 14.15 11.96 13.53 11.61C13.98 11.3 14.26 10.84 14.26 10.22C14.26 8.92 13.23 8.25 12 8.25ZM12 11.09C11.48 11.09 11.1 10.78 11.1 10.29C11.1 9.79 11.48 9.5 12 9.5C12.52 9.5 12.9 9.79 12.9 10.29C12.9 10.78 12.52 11.09 12 11.09ZM12 14C11.34 14 10.86 13.67 10.86 13.07C10.86 12.47 11.34 12.15 12 12.15C12.66 12.15 13.14 12.48 13.14 13.07C13.14 13.67 12.66 14 12 14Z" fill="black"/>
              </svg>

            </div>
            <div class="text-left pl-3">
              <p class="text-[13px] leading-[15px]">Single-day package starts at</p>
              <h4 class="mt-[4px] text-xl font-bold leading-6"><?php echo $videography['single_day_price']; ?></h4>
            </div>
          </div>
          <div class="bg-[#F7F4F2] px-5 py-[15px] rounded-[20px] flex mt-[15px]">
            <div class="w-[56px] h-[56px] inline-flex items-center justify-center min-w-[56px] rounded-2xl bg-[#F99FBB]">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M8 2V5" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M16 2V5" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M3.5 9.08984H20.5" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M22 19C22 19.75 21.79 20.46 21.42 21.06C20.73 22.22 19.46 23 18 23C16.99 23 16.07 22.63 15.37 22C15.06 21.74 14.79 21.42 14.58 21.06C14.21 20.46 14 19.75 14 19C14 16.79 15.79 15 18 15C19.2 15 20.27 15.53 21 16.36C21.62 17.07 22 17.99 22 19Z" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M16.4395 18.9995L17.4295 19.9895L19.5594 18.0195" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M21 8.5V16.36C20.27 15.53 19.2 15 18 15C15.79 15 14 16.79 14 19C14 19.75 14.21 20.46 14.58 21.06C14.79 21.42 15.06 21.74 15.37 22H8C4.5 22 3 20 3 17V8.5C3 5.5 4.5 3.5 8 3.5H16C19.5 3.5 21 5.5 21 8.5Z" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M11.9945 13.6992H12.0035" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M8.29529 13.6992H8.30427" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M8.29529 16.6992H8.30427" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>

            </div>
            <div class="text-left pl-3">
              <p class="text-[13px] leading-[15px]">Multi-day package starts at</p>
              <h4 class="mt-[4px] text-xl font-bold leading-6"><?php echo $videography['multi_day_price']; ?></h4>
            </div>
          </div>
        </div>
        
      </div>
    </div>
    <div class="px-[30px]">
          <a href="<?php echo $videography['cta_link']; ?>" class="w-full h-11 px-5 py-3.5 rounded border text-black hover:bg-black hover:text-white border-black justify-center items-center gap-2.5 inline-flex">
            <span class="text-xs font-bold uppercase tracking-wider">Let’s Talk</span>
          </a>
          <p class="text-center text-black text-xs font-normal italic mt-4">
          <?php echo $videography['price_update_caption']; ?>
          </p>
        </div>
  </div>
  <div class="rounded-[20px] bg-white pt-[10px] px-[10px] pb-[30px] drop-shadow-md w-full text-center flex flex-col justify-between">
    <div class="">
      <div class="bg-[#F7F4F2] rounded-[20px] overflow-hidden text-center pb-5">
        <img class="h-[151px] object-cover w-full" height="151" width="310" src="<?php echo $photoandvideo['cover_image']['url']; ?>"/>
        <h3 class="text-[#A07A5A] text-lg uppercase font-bold mt-[18px] leading-[21px]"><?php echo $photoandvideo['title']; ?></h3>
        <p class="text-sm capitalize mt-2 leading-[17px]"><?php echo $photoandvideo['subtitle']; ?></p>
      </div>
      <div class="pt-5 pb-[30px] px-[30px] flex flex-col justify-between">
        <div>
          <p class="text-sm"><?php echo $photoandvideo['caption']; ?></p>
          <div class="bg-[#F7F4F2] px-5 py-[15px] rounded-[20px] flex mt-[15px]">
            <div class="w-[56px] h-[56px] inline-flex items-center justify-center min-w-[56px] rounded-2xl bg-[#F99FBB]">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M8 2V5" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M16 2V5" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M16 3.5C19.33 3.68 21 4.95 21 9.65V15.83C21 19.95 20 22.01 15 22.01H9C4 22.01 3 19.95 3 15.83V9.65C3 4.95 4.67 3.69 8 3.5H16Z" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M20.75 17.5996H3.25" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M12 8.25C10.77 8.25 9.73 8.92 9.73 10.22C9.73 10.84 10.02 11.31 10.46 11.61C9.85 11.97 9.5 12.55 9.5 13.23C9.5 14.47 10.45 15.24 12 15.24C13.54 15.24 14.5 14.47 14.5 13.23C14.5 12.55 14.15 11.96 13.53 11.61C13.98 11.3 14.26 10.84 14.26 10.22C14.26 8.92 13.23 8.25 12 8.25ZM12 11.09C11.48 11.09 11.1 10.78 11.1 10.29C11.1 9.79 11.48 9.5 12 9.5C12.52 9.5 12.9 9.79 12.9 10.29C12.9 10.78 12.52 11.09 12 11.09ZM12 14C11.34 14 10.86 13.67 10.86 13.07C10.86 12.47 11.34 12.15 12 12.15C12.66 12.15 13.14 12.48 13.14 13.07C13.14 13.67 12.66 14 12 14Z" fill="black"/>
              </svg>

            </div>
            <div class="text-left pl-3">
              <p class="text-[13px] leading-[15px]">Single-day package starts at</p>
              <h4 class="mt-[4px] text-xl font-bold leading-6"><?php echo $photoandvideo['single_day_price']; ?></h4>
            </div>
          </div>
          <div class="bg-[#F7F4F2] px-5 py-[15px] rounded-[20px] flex mt-[15px]">
            <div class="w-[56px] h-[56px] inline-flex items-center justify-center min-w-[56px] rounded-2xl bg-[#F99FBB]">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M8 2V5" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M16 2V5" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M3.5 9.08984H20.5" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M22 19C22 19.75 21.79 20.46 21.42 21.06C20.73 22.22 19.46 23 18 23C16.99 23 16.07 22.63 15.37 22C15.06 21.74 14.79 21.42 14.58 21.06C14.21 20.46 14 19.75 14 19C14 16.79 15.79 15 18 15C19.2 15 20.27 15.53 21 16.36C21.62 17.07 22 17.99 22 19Z" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M16.4395 18.9995L17.4295 19.9895L19.5594 18.0195" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M21 8.5V16.36C20.27 15.53 19.2 15 18 15C15.79 15 14 16.79 14 19C14 19.75 14.21 20.46 14.58 21.06C14.79 21.42 15.06 21.74 15.37 22H8C4.5 22 3 20 3 17V8.5C3 5.5 4.5 3.5 8 3.5H16C19.5 3.5 21 5.5 21 8.5Z" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M11.9945 13.6992H12.0035" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M8.29529 13.6992H8.30427" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M8.29529 16.6992H8.30427" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>

            </div>
            <div class="text-left pl-3">
              <p class="text-[13px] leading-[15px]">Multi-day package starts at</p>
              <h4 class="mt-[4px] text-xl font-bold leading-6"><?php echo $photoandvideo['multi_day_price']; ?></h4>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="px-[30px]">
          <a href="<?php echo $photoandvideo['cta_link']; ?>" class="w-full h-11 px-5 py-3.5 rounded border text-black hover:bg-black hover:text-white border-black justify-center items-center gap-2.5 inline-flex">
            <span class="text-xs font-bold uppercase tracking-wider">Let’s Talk</span>
          </a>
          <p class="text-center text-black text-xs font-normal italic mt-4">
          <?php echo $photoandvideo['price_update_caption']; ?>
          </p>
    </div>
  </div>
  <div class="rounded-[20px] bg-white p-[10px] drop-shadow-md w-full text-center pt-[10px] px-[10px] pb-[30px] flex flex-col justify-between">
    <div>
      <div class="bg-[#F7F4F2] rounded-[20px] overflow-hidden text-center pb-5">
        <img class="h-[151px] object-cover w-full" height="151" width="310" src="<?php echo $family['cover_image']['url']; ?>"/>
        <h3 class="text-[#A07A5A] text-lg uppercase font-bold mt-[18px] leading-[21px]"><?php echo $family['title']; ?></h3>
        <p class="text-sm capitalize mt-2 leading-[17px]"><?php echo $family['subtitle']; ?></p>
      </div>
      <div class="pt-5 pb-[30px] px-[30px] flex flex-col justify-between">
        <div>
          <p class="text-sm"><?php echo $family['caption']; ?></p>
          <div class="bg-[#F7F4F2] px-5 py-[15px] rounded-[20px] flex mt-[15px]">
            <div class="w-[56px] h-[56px] inline-flex items-center justify-center min-w-[56px] rounded-2xl bg-[#F99FBB]">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M8 2V5" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M16 2V5" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M16 3.5C19.33 3.68 21 4.95 21 9.65V15.83C21 19.95 20 22.01 15 22.01H9C4 22.01 3 19.95 3 15.83V9.65C3 4.95 4.67 3.69 8 3.5H16Z" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M20.75 17.5996H3.25" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M12 8.25C10.77 8.25 9.73 8.92 9.73 10.22C9.73 10.84 10.02 11.31 10.46 11.61C9.85 11.97 9.5 12.55 9.5 13.23C9.5 14.47 10.45 15.24 12 15.24C13.54 15.24 14.5 14.47 14.5 13.23C14.5 12.55 14.15 11.96 13.53 11.61C13.98 11.3 14.26 10.84 14.26 10.22C14.26 8.92 13.23 8.25 12 8.25ZM12 11.09C11.48 11.09 11.1 10.78 11.1 10.29C11.1 9.79 11.48 9.5 12 9.5C12.52 9.5 12.9 9.79 12.9 10.29C12.9 10.78 12.52 11.09 12 11.09ZM12 14C11.34 14 10.86 13.67 10.86 13.07C10.86 12.47 11.34 12.15 12 12.15C12.66 12.15 13.14 12.48 13.14 13.07C13.14 13.67 12.66 14 12 14Z" fill="black"/>
              </svg>

            </div>
            <div class="text-left pl-3">
              <p class="text-[13px] leading-[15px]">Family sessions and lifestyle:</p>
              <h4 class="mt-[4px] text-xl font-bold leading-6"><?php echo $family['price']; ?></h4>
            </div>
          </div>

          <p class="text-xs font-normal italic mt-[30px]"><?php echo $family['description'];?></p>
        </div>
        
      </div>
    </div>
    <div class="px-[30px]">
          <a href="<?php echo $family['cta_link']; ?>" class="w-full h-11 px-5 py-3.5 rounded border text-black hover:bg-black hover:text-white border-black justify-center items-center gap-2.5 inline-flex">
            <span class="text-xs font-bold uppercase tracking-wider">Let’s Talk</span>
          </a>
          <p class="text-center text-black text-xs font-normal italic mt-4">
          <?php echo $family['price_update_caption']; ?>
          </p>
        </div>
  </div>
</div>

<?php get_footer(); ?>

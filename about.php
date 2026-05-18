<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <!-- <link rel="stylesheet" href="input.css"> -->
  <link rel="stylesheet" href="./output.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="input.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body class="bg-black">
    <!--head-->
   <div class="header   relative bg-[url(./assits/imgs/bg2/bgtoabout/bgabout.png)] bg-fixed bg-center">
    <div class="bg-black/50 h-screen inset-0">
      <div class="m-auto container">
        <!--Navigation Bar-->
        <nav class="py-2.5 fixed top-0 left-0  w-full z-50 bg-transparent mx-auto">
          <div class="text-yellow-500/90 relative container p-4 md:px-0 mx-auto flex   items-center justify-between">
            <div class="menu block md:hidden">
              <details class="dropdown">
  <summary class="btn">  <i class="fa-solid fa-bars fa-xl" style="color: #FFD43B;"></i></summary>
  <div class="menu dropdown-content bg-base-100 flex flex-col rounded-box z-1  shadow-sm">
   <a href="main.html"
                    class="text-[14px] p-2 rounded-[20px] hover:bg-white transition-all font-bold">Home</a>
    <a href="about.php" class="text-[14px] p-2 rounded-[20px] hover:bg-white transition-all font-bold">About</a>
       <a href="service.html"
                    class="text-[14px] p-2 rounded-[20px] hover:bg-white transition-all font-bold">Services</a>
        <a href="#" class="text-[14px] p-2 rounded-[20px] hover:bg-white transition-all font-bold">Cars</a>
          <a href="Blog.html" class="text-[14px] p-2 rounded-[20px] hover:bg-white transition-all font-bold">Blog</a>
            <a href="contact.html" class="text-[14px] p-2 rounded-[20px] hover:bg-white transition-all font-bold">Contact</a>
  </div>
</details>
            </div>
            <div class="logo w-30">
              <a href="main.html"><img src="./assits/imgs/cars/logo.png" width="100"></a>
            </div>
            <div class="nav hidden md:block">
              <ul class="flex gap-2.5">
                <li>
                  <a href="main.html"
                    class="text-[14px] p-2 rounded-[20px] hover:bg-white transition-all font-bold">Home</a>
                </li>
                <li>
                  <a href="about.php" class="text-[14px] p-2 rounded-[20px] hover:bg-white transition-all font-bold">About</a>
                </li>
                <li>
                  <a href="service.html"
                    class="text-[14px] p-2 rounded-[20px] hover:bg-white transition-all font-bold">Services</a>
                </li>
                <li>
                  <a href="#" class="text-[14px] p-2 rounded-[20px] hover:bg-white transition-all font-bold">Cars</a>
                </li>
                <li>
                  <a href="Blog.html" class="text-[14px] p-2 rounded-[20px] hover:bg-white transition-all font-bold">Blog</a>
                </li>
                <li>
                  <a href="contact.html" class="text-[14px] p-2 rounded-[20px] hover:bg-white transition-all font-bold">Contact</a>
                </li>
              </ul>
            </div>
            <div class="icons">
              <ul class="flex gap-2.5 items-center">
                <li>
                  <a href="#" class=" p-2 rounded-[20px] border-2 border-amber-300 hover:bg-white transition-all"><i
                      class="fa-solid fa-phone fa-xl" style="color: #FFD43B;"></i></a>
                </li>
                <li>
                  <p class="text-[12px] font-bold">Need help?<br>0597304276</p>
                </li>
              </ul>
            </div>
          </div>
        </nav>
        <!--Main Content-->
        <section class="landpage h-[800px] relative place-items-center p-4  grid grid-cols-1 md:grid-cols-2 ">
          <div class="flex  flex-col w-fit h-fit  rounded-2xl">
            <h2 class="text-yellow-500/90 text-center relative text-[10px]">
              <pre>R E N Y A X</pre>
            </h2>
            <h1 class="flex flex-row text-3xl">About <p class="text-amber-300 mx-2">US</p></h1>
          </div>
        </section>
      </div>
    </div>
  </div>
<!--after main-->
<section>
    <div class="container mx-auto py-10">
        <div class="grid grid-cols-1 md:grid-cols-2">
            <div class="flex flex-col">
                 <h2 class="text-yellow-500/90  text-[10px]">
              <pre>R E N Y A X</pre>
            </h2>
            <h1 class="text-2xl font-bold text-white">
                We Are More Than
            </h1>
             <h1 class="text-yellow-500 text-2xl font-bold">A Car Rental Company</h1>
             <p class="text-gray-500">Lorem ipsum dolor sit amet consectetur adipisicing elit. Sunt provident nam maxime, excepturi laboriosam dolorum, harum quas obcaecati dignissimos hic, facere maiores pariatur. Ducimus perferendis iste, amet error distinctio necessitatibus aspernatur sint ullam, deserunt obcaecati natus aut aliquid repudiandae consequuntur.</p>
             <p class="text-teal-600 py-2">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Corrupti sequi cumque obcaecati minima quos deserunt!</p>
             <div>
                <div class="flex items-center  gap-3">
                    <i class="fa-solid bg-gray-600 p-2 rounded-2xl fa-check fa-lg" style="color: rgb(255, 212, 59);"></i>
                    <p class="text-gray-600">Lorem ipsum dolor sit amet consectetur.</p>
                </div>
                 <div class="flex gap-3 items-center">
                    <i class="fa-solid bg-gray-600 p-2 rounded-2xl fa-check fa-lg" style="color: rgb(255, 212, 59);"></i>
                    <p class="text-gray-600">Lorem ipsum dolor sit amet consectetur.</p>
                </div>
             </div>
            </div>
            <div class="text-teal-600 py-5">
                <img class="rounded-2xl h-64 mx-auto  hover:scale-110 transition duration-300" src="./assits/imgs/assistant/ass2.png"
            </div>
        </div>
    </div>
</section>
<!--map-->
<div class="container mx-auto">  <iframe class="mt-5 rounded-2xl"
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3391.654837950658!2d35.203289!3d31.899642!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1502dbe7e12b8a6f%3A0x8f9e29f0c2e54c11!2sRamallah!"
  width="100%"
  height="500"
  style="border:0;"
  loading="lazy"
  referrerpolicy="no-referrer-when-downgrade">
</iframe></div>
<!--People's opinions-->
<section>
    <div class="container mx-auto py-10">
          <div class="bg-yellow-500/90   grid grid-cols-1 place-items-center h-fit w-fit mx-auto my-9 rounded-2xl ">
        <span class="p-2  rounded-2xl ring-8">People's opinions</span>
      </div>
      <div class="flex items-center  justify-center">
  
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 my-10 gap-8">

    <!-- Card 1 -->
    <div class="relative bg-amber-400  rounded-xl  max-lg:my-6  shadow-lg pt-16 pb-6 px-6 text-center">
      
      <div class="absolute -top-12 left-1/2 -translate-x-1/2">
        <img 
          src="./assits/imgs/po/po1.webp"
          class="w-24 h-24 rounded-full  ring-4 shadow-md object-cover"
        />
      </div>

      <h2 class="text-lg font-bold mt-2">America<i class="fa-solid px-2 fa-plane-departure fa-lg" style="color: rgb(16, 16, 16);"></i></h2>

      <p class="text-gray-500 mt-2">
       Lorem ipsum dolor sit amet consectetur adipisicing elit.
Repellendus, doloremque. Tempora assumenda nemo saepe
consequatur accusamus.
      </p>

      <div class="flex justify-between gap-3 mt-4">
         <button
              class="btn text-black-600 my-3 rounded-2xl ring-4 p-1 transition-all focus-within:ring-emerald-400 bg-yellow-500/90 hover:bg-emerald-300"
              onclick="my_modal_113.showModal()">opinions</button>
            <dialog id="my_modal_113" class="modal rounded-2xl   bg-[url(./assits/imgs/logos/8.png)]  bg-center bg-no-repeat bg-cover h-96 bg-black">
              <div class="modal-box p-5">
                <h3 class="text-lg font-bold bg-amber-500 rounded-2xl w-fit mx-auto text-red-600 p-1">opinions <i class="fa-solid fa-square-poll-horizontal" style="color: rgb(250, 3, 3);"></i></h3>
                <p class="py-4 text-orange-500 bg-black font-bold my-10">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Consectetur, officia! Sed
                  nihil ad saepe<br> iure voluptatibus veniam quia? dolor sit amet consectetur adipisicing elit. Consectetur, officia! Sed <i class="fa-solid fa-filter-circle-dollar fa-xl" style="color: rgb(247, 132, 0);"></i> </p>
                <div class="modal-action">
                  <form method="dialog">
                    <!-- if there is a button in form, it will close the modal -->
                    <button class="btn ring-2 p-1 rounded-2xl bg-amber-600 transition-all hover:bg-green-200">Close</button>
                  </form>
                </div>
              </div>
            </dialog>
         <button
              class="btn text-black-600 my-3 rounded-2xl ring-4 p-1 transition-all focus-within:ring-emerald-400 bg-yellow-500/90 hover:bg-emerald-300"
              onclick="my_modal_112.showModal()">Quality</button>
            <dialog id="my_modal_112" class="modal rounded-2xl  bg-[url(./assits/imgs/cars/car3.png)]  bg-center bg-no-repeat bg-cover h-96 bg-black">
              <div class="modal-box p-5">
                <h3 class="text-lg font-bold bg-amber-500 rounded-2xl w-fit mx-auto text-red-600 p-1">Quality <i class="fa-solid fa-medal fa-lg" style="color: rgb(250, 72, 1);"></i> </h3>
                <p class="py-4 text-orange-500 bg-black rounded-2xl p-1 font-bold my-10">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Consectetur, officia! Sed
                  nihil ad saepe<br> iure voluptatibus veniam quia? dolor sit amet consectetur adipisicing elit. Consectetur, officia! Sed <i class="fa-solid fa-medal fa-lg" style="color: rgb(247, 99, 0);"></i> </p>
                <div class="modal-action">
                  <form method="dialog">
                    <!-- if there is a button in form, it will close the modal -->
                    <button class="btn ring-2 p-1 rounded-2xl bg-amber-600 transition-all hover:bg-green-200">Close</button>
                  </form>
                </div>
              </div>
            </dialog>
      </div>

    </div>


    <!-- Card 2 -->
    <div class="relative bg-amber-400  rounded-xl  max-lg:my-6  shadow-lg pt-16 pb-6 px-6 text-center">
      
      <div class="absolute -top-12 left-1/2 -translate-x-1/2">
        <img 
          src="./assits/imgs/po/po2.webp"
          class="w-24 h-24 rounded-full  ring-4 shadow-md object-cover"
        />
      </div>

      <h2 class="text-lg font-bold mt-2">Russia<i class="fa-solid px-2 fa-plane fa-lg" style="color: rgb(3, 3, 3);"></i></h2>

      <p class="text-gray-500 mt-2">
       Lorem ipsum dolor sit amet consectetur adipisicing elit.
Repellendus, doloremque. Tempora assumenda nemo saepe
consequatur accusamus.
      </p>

      <div class="flex justify-between gap-3 mt-4">
         <button
              class="btn text-black-600 my-3 rounded-2xl ring-4 p-1 transition-all focus-within:ring-emerald-400 bg-yellow-500/90 hover:bg-emerald-300"
              onclick="my_modal_114.showModal()">opinions</button>
            <dialog id="my_modal_114" class="modal rounded-2xl   bg-[url(./assits/imgs/logos/7.png)]  bg-center bg-no-repeat bg-cover h-96 bg-black">
              <div class="modal-box p-5">
                <h3 class="text-lg font-bold bg-amber-500 rounded-2xl w-fit mx-auto text-red-600 p-1">opinions <i class="fa-solid fa-square-poll-horizontal" style="color: rgb(250, 3, 3);"></i></h3>
                <p class="py-4 text-orange-500 bg-black font-bold my-10">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Consectetur, officia! Sed
                  nihil ad saepe<br> iure voluptatibus veniam quia? dolor sit amet consectetur adipisicing elit. Consectetur, officia! Sed <i class="fa-solid fa-filter-circle-dollar fa-xl" style="color: rgb(247, 132, 0);"></i> </p>
                <div class="modal-action">
                  <form method="dialog">
                    <!-- if there is a button in form, it will close the modal -->
                    <button class="btn ring-2 p-1 rounded-2xl bg-amber-600 transition-all hover:bg-green-200">Close</button>
                  </form>
                </div>
              </div>
            </dialog>
         <button
              class="btn text-black-600 my-3 rounded-2xl ring-4 p-1 transition-all focus-within:ring-emerald-400 bg-yellow-500/90 hover:bg-emerald-300"
              onclick="my_modal_115.showModal()">Quality</button>
            <dialog id="my_modal_115" class="modal rounded-2xl  bg-[url(./assits/imgs/cars/car2.png)]  bg-center bg-no-repeat bg-cover h-96 bg-black">
              <div class="modal-box p-5">
                <h3 class="text-lg font-bold bg-amber-500 rounded-2xl w-fit mx-auto text-red-600 p-1">Quality <i class="fa-solid fa-medal fa-lg" style="color: rgb(250, 72, 1);"></i> </h3>
                <p class="py-4 text-orange-500 bg-black rounded-2xl p-1 font-bold my-10">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Consectetur, officia! Sed
                  nihil ad saepe<br> iure voluptatibus veniam quia? dolor sit amet consectetur adipisicing elit. Consectetur, officia! Sed <i class="fa-solid fa-medal fa-lg" style="color: rgb(247, 99, 0);"></i> </p>
                <div class="modal-action">
                  <form method="dialog">
                    <!-- if there is a button in form, it will close the modal -->
                    <button class="btn ring-2 p-1 rounded-2xl bg-amber-600 transition-all hover:bg-green-200">Close</button>
                  </form>
                </div>
              </div>
            </dialog>
      </div>

    </div>


    <!-- Card 3 -->
    <div class="relative bg-amber-400  rounded-xl  max-lg:my-6  shadow-lg pt-16 pb-6 px-6 text-center">
      
      <div class="absolute -top-12 left-1/2 -translate-x-1/2">
        <img 
          src="./assits/imgs/po/po3.webp"
          class="w-24 h-24 rounded-full  ring-4 shadow-md object-cover"
        />
      </div>

      <h2 class="text-lg font-bold mt-2 ">France<i class="fa-solid px-2 fa-flag fa-lg" style="color: rgb(2, 2, 2);"></i></h2>

      <p class="text-gray-500 mt-2">
       Lorem ipsum dolor sit amet consectetur adipisicing elit.
Repellendus, doloremque. Tempora assumenda nemo saepe
consequatur accusamus.
      </p>

      <div class="flex justify-between gap-3 mt-4">
         <button
              class="btn text-black-600 my-3 rounded-2xl ring-4 p-1 transition-all focus-within:ring-emerald-400 bg-yellow-500/90 hover:bg-emerald-300"
              onclick="my_modal_120.showModal()">opinions</button>
            <dialog id="my_modal_120" class="modal rounded-2xl   bg-[url(./assits/imgs/logos/5.png)]  bg-center bg-no-repeat bg-cover h-96 bg-black">
              <div class="modal-box p-5">
                <h3 class="text-lg font-bold bg-amber-500 rounded-2xl w-fit mx-auto text-red-600 p-1">opinions <i class="fa-solid fa-square-poll-horizontal" style="color: rgb(250, 3, 3);"></i></h3>
                <p class="py-4 text-orange-500 bg-black font-bold my-10">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Consectetur, officia! Sed
                  nihil ad saepe<br> iure voluptatibus veniam quia? dolor sit amet consectetur adipisicing elit. Consectetur, officia! Sed <i class="fa-solid fa-filter-circle-dollar fa-xl" style="color: rgb(247, 132, 0);"></i> </p>
                <div class="modal-action">
                  <form method="dialog">
                    <!-- if there is a button in form, it will close the modal -->
                    <button class="btn ring-2 p-1 rounded-2xl bg-amber-600 transition-all hover:bg-green-200">Close</button>
                  </form>
                </div>
              </div>
            </dialog>
         <button
              class="btn text-black-600 my-3 rounded-2xl ring-4 p-1 transition-all focus-within:ring-emerald-400 bg-yellow-500/90 hover:bg-emerald-300"
              onclick="my_modal_121.showModal()">Quality</button>
            <dialog id="my_modal_121" class="modal rounded-2xl  bg-[url(./assits/imgs/cars/car1.png)]  bg-center bg-no-repeat bg-cover h-96 bg-black">
              <div class="modal-box p-5">
                <h3 class="text-lg font-bold bg-amber-500 rounded-2xl w-fit mx-auto text-red-600 p-1">Quality <i class="fa-solid fa-medal fa-lg" style="color: rgb(250, 72, 1);"></i> </h3>
                <p class="py-4 text-orange-500 bg-black rounded-2xl p-1 font-bold my-10">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Consectetur, officia! Sed
                  nihil ad saepe<br> iure voluptatibus veniam quia? dolor sit amet consectetur adipisicing elit. Consectetur, officia! Sed <i class="fa-solid fa-medal fa-lg" style="color: rgb(247, 99, 0);"></i> </p>
                <div class="modal-action">
                  <form method="dialog">
                    <!-- if there is a button in form, it will close the modal -->
                    <button class="btn ring-2 p-1 rounded-2xl bg-amber-600 transition-all hover:bg-green-200">Close</button>
                  </form>
                </div>
              </div>
            </dialog>
      </div>

    </div>


  </div>

</div>
    </div>
</section>
<!--users-->
<section>
    <div class="container mx-auto">
        <div class="bg-yellow-500/90  grid grid-cols-1 place-items-center h-fit w-fit mx-auto my-9 rounded-2xl ">
        <span class="p-2 rounded-2xl ring-8">Log in</span>
      </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
                <img class="rounded-3xl ring-4 m-auto w-64 md:h-fit" src="./assits/imgs/users/login.jpg">
            </div>
<div class="flex flex-row max-lg:flex-col mx-auto container  gap-4">
<form action="Login.php" method="POST" class="fieldset bg-base-200 bg-gray-500  rounded-2xl border-base-300 rounded-box w-xs  flex flex-col gap-5 px-1">
  <fieldset class="fieldset flex flex-col p-1">
    <label class="label mx-auto ring-4 rounded my-2 p-0.5 bg-amber-600 text-white">Email</label>
    <input type="email" name="email" class="input ring-2 rounded validator" placeholder="Email..." required />
    <p class="validator-hint hidden">Required</p>
  </fieldset>

  <fieldset>
      <label class="label mx-auto bg-amber-600 ring-4 rounded my-2 p-0.5 text-white">
          Password
      </label>
      <input
              type="password"
              name="password"
              class="input ring-2 rounded validator"
              placeholder="Password..."
              required
      />
      <span class="validator-hint hidden">Required</span>
  </fieldset>

  <button class="btn btn-neutral mt-4 p-1 bg-yellow-500 rounded-2xl hover:bg-green-500 hover:text-black transition text-white duration-300" type="submit">Login</button>
  <button class="btn btn-ghost mt-1 p-1 my-2 bg-yellow-500 rounded-2xl hover:bg-green-500 hover:text-black text-white transition duration-300" type="reset">Reset</button>
</form>
<form class="fieldset bg-base-200 bg-gray-800  rounded-2xl border-base-300 rounded-box w-xs  flex flex-col gap-5  ">
      <fieldset class="fieldset  p-1 flex flex-col">
    <label class="label mx-auto bg-amber-600 ring-4 rounded my-2 p-0.5 text-white">masseg</label>
    <input type="text" class="input ring-2 rounded validator" placeholder="text..." required />
    <p class="validator-hint hidden">Required</p>
  </fieldset>
  <input type="date" class="input rounded m-1 validator" required placeholder="Pick a date in 2025" 
min="2025-01-01" max="2025-12-31"
  title="Must be valid URL" />
<p class="validator-hint p-1 text-white">Must be 2025</p>
    <button class="btn btn-neutral p-1 mt-4 bg-yellow-500 rounded-2xl hover:bg-green-500 hover:text-black text-white transition duration-300 " type="submit">send</button>

</form>

</div>
        </div>
    </div>
</section>
<!--vedio-->
<div style="display: flex; justify-content: center; align-items: center; margin: 20px 0;">
  <div style="width: 90%; max-width: 900px; aspect-ratio: 16/9;">
    <iframe 
    class="rounded-3xl"
      src="https://www.youtube.com/embed/4Uw6T8BJhLQ" 
      title="THE 10 MOST LUXURIOUS CARS OF 2025" 
      frameborder="0" 
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
      allowfullscreen
      style="width: 100%; height: 100%;">
    </iframe>
  </div>
</div>
<!--Payment method-->
<section>
  <div class="container  mx-auto my-8">
    <div class="bg-yellow-500/90  grid grid-cols-1 place-items-center h-fit w-fit mx-auto my-5 rounded-2xl ">
        <span class="p-2 rounded-2xl ring-8">Payment method</span>
      </div>
   
    <div class="container px-4 py-16 space-y-20">

  <!-- Row 1: VISA USA -->
  <div class="grid md:grid-cols-2 gap-12 items-center">

    <!-- CARD -->
    <div class="flex justify-center">
      <div class="[perspective:1000px]">
        <div class="relative w-80 h-52 transition-transform duration-700 [transform-style:preserve-3d] hover:[transform:rotateY(180deg)]">
          <!-- FRONT -->
          <div class="absolute inset-0 rounded-3xl p-5 text-orange-400 font-bold 
                      bg-[url('https://upload.wikimedia.org/wikipedia/en/a/a4/Flag_of_the_United_States.svg')] bg-cover bg-center
                     ">
            <h3 class="font-bold text-lg">VISA USA</h3>
            <p class="mt-8 text-xl tracking-widest">**** **** **** 1234</p>
            <div class="flex justify-between mt-8 text-sm">
              <span>AYHAM</span>
              <span>12/28</span>
            </div>
          </div>
          <!-- BACK -->
          <div class="absolute inset-0 rounded-3xl p-5 text-white 
                      bg-black [transform:rotateY(180deg)] [backface-visibility:hidden]">
            <div class="bg-gray-700 h-10 w-full mt-4"></div>
            <p class="text-right mt-6">CVV: 123</p>
          </div>
        </div>
      </div>
    </div>

    <!-- FORM -->
    <div class="bg-amber-400 p-6 rounded-3xl" >
      <h2 class="text-xl font-bold mb-4">Enter the card information</h2>
      <form class="cardForm space-y-4" id="cardForm1">
        <input type="text" placeholder="Name of the card owner" required pattern="[A-Za-z\s]+" title="يرجى إدخال الأحرف فقط" class="w-full border border-gray-300 rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-blue-500"/>
        <input type="text" placeholder="Card number" required pattern="\d{16}" maxlength="16" title="يرجى إدخال 16 رقم فقط" class="w-full border border-gray-300 rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-blue-500"/>
        <div class="grid grid-cols-2 gap-4">
          <input type="text" placeholder="MM/YY" required pattern="(0[1-9]|1[0-2])\/\d{2}" title="الشهر/السنة بالشكل MM/YY" class="border border-gray-300 rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-blue-500"/>
          <input type="text" placeholder="CVV" required pattern="\d{3,4}" maxlength="4" title="3 أو 4 أرقام فقط" class="border border-gray-300 rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-blue-500"/>
        </div>
          <div id="cardMessage" class="hidden"></div>
        <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 rounded-xl hover:bg-green-600 transition-colors">
         Send data
        </button>
      </form>
    </div>

  </div>
    <script>
            document.getElementById('cardForm1').addEventListener('submit', function(e) {
                e.preventDefault();
                const inputs = this.querySelectorAll('input');
                const name = inputs[0].value;
                const cardNumber = inputs[1].value;
                const expiry = inputs[2].value;
                const cvv = inputs[3].value;
                const messageDiv = document.getElementById('cardMessage');
                fetch('saveCard.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        name: name,
                        cardNumber: cardNumber,
                        expiry: expiry,
                        cvv: cvv
                    })
                })
                    .then(response => {
                        console.log('Response status:', response.status);
                        return response.json();
                    })
                    .then(data => {
                        console.log('Response data:', data);
                        if (data.success) {
                            messageDiv.className = 'bg-green-100 border border-green-400 text-green-700 rounded-xl p-3 text-center';
                            messageDiv.textContent = '✓ Payment details submitted successfully!';
                        } else {
                            messageDiv.className = 'bg-red-100 border border-red-400 text-red-700 rounded-xl p-3 text-center';
                            messageDiv.textContent = '✗ Error: ' + data.message;
                        }
                        messageDiv.classList.remove('hidden');
                    })
                    .catch(error => {
                        console.log('Fetch error:', error);
                        messageDiv.className = 'bg-red-100 border border-red-400 text-red-700 rounded-xl p-3 text-center';
                        messageDiv.textContent = '✗ Something went wrong. Please try again.';
                        messageDiv.classList.remove('hidden');
                    });
            });
    </script>
  <!-- Row 2: MASTER France -->
  <div class="grid md:grid-cols-2 gap-12 items-center">

    <!-- FORM -->
    <div class="bg-amber-400 p-6 rounded-3xl">
      <h2 class="text-xl font-bold mb-4">Enter the card information</h2>
      <form class="cardForm space-y-4" id="cardForm2">
        <input type="text" placeholder="Name of the card owner" required pattern="[A-Za-z\s]+" title="يرجى إدخال الأحرف فقط" class="w-full border border-gray-300 rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-blue-500"/>
        <input type="text" placeholder="Card number" required pattern="\d{16}" maxlength="16" title="يرجى إدخال 16 رقم فقط" class="w-full border border-gray-300 rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-blue-500"/>
        <div class="grid grid-cols-2 gap-4">
          <input type="text" placeholder="MM/YY" required pattern="(0[1-9]|1[0-2])\/\d{2}" title="الشهر/السنة بالشكل MM/YY" class="border border-gray-300 rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-blue-500"/>
          <input type="text" placeholder="CVV" required pattern="\d{3,4}" maxlength="4" title="3 أو 4 أرقام فقط" class="border border-gray-300 rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-blue-500"/>
        </div>
        <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 rounded-xl hover:bg-green-600 transition-colors">
         Send data
        </button>
      </form>
    </div>

    <!-- CARD -->
    <div class="flex justify-center order-1 md:order-2">
      <div class="group [perspective:1000px]">
        <div class="relative w-80 h-52 transition-transform duration-700 [transform-style:preserve-3d] group-hover:[transform:rotateY(180deg)]">
          <!-- FRONT -->
          <div class="absolute inset-0 rounded-3xl p-5 text-white shadow-2xl
                      bg-[url('https://upload.wikimedia.org/wikipedia/en/c/c3/Flag_of_France.svg')] bg-cover bg-center
                      [backface-visibility:hidden]">
            <h3 class="font-bold text-lg">MASTER France</h3>
            <p class="mt-8 text-xl tracking-widest">**** **** **** 5678</p>
            <div class="flex justify-between mt-8 text-sm">
              <span>AYHAM</span>
              <span>11/27</span>
            </div>
          </div>
          <!-- BACK -->
          <div class="absolute inset-0 rounded-3xl p-5 text-white shadow-2xl
                      bg-black [transform:rotateY(180deg)] [backface-visibility:hidden]">
            <div class="bg-gray-700 h-10 w-full mt-4"></div>
            <p class="text-right mt-6">CVV: 456</p>
          </div>
        </div>
      </div>
    </div>
  </div>
        <script>
            document.getElementById('cardForm2').addEventListener('submit', function(e) {
                e.preventDefault();
                const inputs = this.querySelectorAll('input');
                const name = inputs[0].value;
                const cardNumber = inputs[1].value;
                const expiry = inputs[2].value;
                const cvv = inputs[3].value;
                const messageDiv = document.getElementById('cardMessage');
                fetch('saveCard.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        name: name,
                        cardNumber: cardNumber,
                        expiry: expiry,
                        cvv: cvv
                    })
                })
                    .then(response => {
                        console.log('Response status:', response.status);
                        return response.json();
                    })
                    .then(data => {
                        console.log('Response data:', data);
                        if (data.success) {
                            messageDiv.className = 'bg-green-100 border border-green-400 text-green-700 rounded-xl p-3 text-center';
                            messageDiv.textContent = '✓ Payment details submitted successfully!';
                        } else {
                            messageDiv.className = 'bg-red-100 border border-red-400 text-red-700 rounded-xl p-3 text-center';
                            messageDiv.textContent = '✗ Error: ' + data.message;
                        }
                        messageDiv.classList.remove('hidden');
                    })
                    .catch(error => {
                        console.log('Fetch error:', error);
                        messageDiv.className = 'bg-red-100 border border-red-400 text-red-700 rounded-xl p-3 text-center';
                        messageDiv.textContent = '✗ Something went wrong. Please try again.';
                        messageDiv.classList.remove('hidden');
                    });
            });
        </script>
  <!-- Row 3: VISA Russia -->
  <div class="grid md:grid-cols-2 gap-12 items-center">

    <!-- CARD -->
    <div class="flex justify-center">
      <div class="group [perspective:1000px]">
        <div class="relative w-80 h-52 transition-transform duration-700 [transform-style:preserve-3d] group-hover:[transform:rotateY(180deg)]">
          <!-- FRONT -->
          <div class="absolute inset-0 rounded-3xl p-5 text-black shadow-2xl
                      bg-[url('https://upload.wikimedia.org/wikipedia/en/f/f3/Flag_of_Russia.svg')] bg-cover bg-center
                      [backface-visibility:hidden]">
            <h3 class="font-bold text-lg">VISA Russia</h3>
            <p class="mt-8 text-xl tracking-widest">**** **** **** 9999</p>
            <div class="flex justify-between mt-8 text-sm">
              <span>AYHAM</span>
              <span>01/30</span>
            </div>
          </div>
          <!-- BACK -->
          <div class="absolute inset-0 rounded-3xl p-5 text-white shadow-2xl
                      bg-black [transform:rotateY(180deg)] [backface-visibility:hidden]">
            <div class="bg-gray-700 h-10 w-full mt-4"></div>
            <p class="text-right mt-6">CVV: 999</p>
          </div>
        </div>
      </div>
    </div>

    <!-- FORM -->
     <div class="bg-amber-400 p-6 rounded-3xl">
      <h2 class="text-xl font-bold mb-4">Enter the card information</h2>
      <form class="cardForm space-y-4" id="cardForm3">
        <input type="text" placeholder="Name of the card owner" required pattern="[A-Za-z]+" title="يرجى إدخال الأحرف فقط" class="w-full border border-gray-300 rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-blue-500"/>
        <input type="text" placeholder="Card number" required pattern="\d{16}" maxlength="16" title="يرجى إدخال 16 رقم فقط" class="w-full border border-gray-300 rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-blue-500"/>
        <div class="grid grid-cols-2 gap-4">
          <input type="text" placeholder="MM/YY" required pattern="(0[1-9]|1[0-2])\/\d{2}" title="الشهر/السنة بالشكل MM/YY" class="border border-gray-300 rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-blue-500"/>
          <input type="text" placeholder="CVV" required pattern="\d{3,4}" maxlength="4" title="3 أو 4 أرقام فقط" class="border border-gray-300 rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-blue-500"/>
        </div>
        <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 rounded-xl hover:bg-green-600 transition-colors">
         Send data
        </button>
      </form>
    </div>
  </div>
</div>
</div>
  </div>
    <script>
        document.getElementById('cardForm3').addEventListener('submit', function(e) {
            e.preventDefault();
            const inputs = this.querySelectorAll('input');
            const name = inputs[0].value;
            const cardNumber = inputs[1].value;
            const expiry = inputs[2].value;
            const cvv = inputs[3].value;
            const messageDiv = document.getElementById('cardMessage');
            fetch('saveCard.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    name: name,
                    cardNumber: cardNumber,
                    expiry: expiry,
                    cvv: cvv
                })
            })
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Response data:', data);
                    if (data.success) {
                        messageDiv.className = 'bg-green-100 border border-green-400 text-green-700 rounded-xl p-3 text-center';
                        messageDiv.textContent = '✓ Payment details submitted successfully!';
                    } else {
                        messageDiv.className = 'bg-red-100 border border-red-400 text-red-700 rounded-xl p-3 text-center';
                        messageDiv.textContent = '✗ Error: ' + data.message;
                    }
                    messageDiv.classList.remove('hidden');
                })
                .catch(error => {
                    console.log('Fetch error:', error);
                    messageDiv.className = 'bg-red-100 border border-red-400 text-red-700 rounded-xl p-3 text-center';
                    messageDiv.textContent = '✗ Something went wrong. Please try again.';
                    messageDiv.classList.remove('hidden');
                });
        });
    </script>
</section>
<!--befor footer-->
 <section class="py-2">
      <div class="container mx-auto">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-1">

          <div class="flex md:flex-col gap-4 bg-gray-500/40 ring-4">
            <div class=" flex   items-center justify-center  transition-all my-auto">
              <i class="fa-solid bg-amber-600 py-5 px-2 rounded-2xl fa-location-dot fa-2xl"
                style="color: rgb(255, 212, 59);"></i>
            </div>

            <div class="flex flex-col items-center">
              <div class="m-2 flex gap-2 ring-4 rounded-2xl bg-black p-1">
                <h1 class="text-yellow-500">Call us</h1>
                <a href="#" class="hover:text-green-700 transition-all text-yellow-600  font-bold  ">Map</a>
              </div>
              <p class="text-yellow-500">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Quam vitae eligendi expedita inventore
                perferendis ducimus, ex rerum voluptatem voluptatum excepturi!

              </p>
            </div>
          </div>
          <div class="flex md:flex-col gap-4 bg-gray-500/40 ring-4">
            <div class=" flex   items-center justify-center  transition-all my-auto py-2">
              <i class="fa-solid bg-amber-600 py-5 px-2 rounded-2xl fa-envelope px-2 py-5 fa-2xl"
                style="color: rgb(240, 205, 9);"></i>

            </div>

            <div class="flex flex-col items-center">
              <div class="m-2 flex gap-2 ring-4 rounded-2xl bg-black p-1">
                <h1 class="text-yellow-500">Call us</h1>
                <a href="#" class="hover:text-green-700 text-yellow-600 transition-all font-bold ">link</a>
              </div>
              <p class="text-yellow-500">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Quam vitae eligendi expedita inventore
                perferendis ducimus, ex rerum voluptatem voluptatum excepturi!

              </p>
            </div>
          </div>

          <div class="flex md:flex-col gap-4 bg-gray-500/40 ring-4">
            <div class=" flex   items-center justify-center  transition-all my-auto">
              <i class="fa-solid fa-phone-volume bg-amber-600 py-5 px-2 rounded-2xl fa-2xl"
                style="color: rgb(255, 212, 59);"></i>
            </div>

            <div class="flex flex-col items-center">
              <div class="m-2 flex gap-2 ring-4 rounded-2xl bg-black p-1">
                <h1 class="text-yellow-500">Call us</h1>
                <a href="#"
                  class="hover:text-green-700 transition-all text-yellow-600  font-bold ">+0293-99338-99383</a>
              </div>
              <p class="text-yellow-500">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Quam vitae eligendi expedita inventore
                perferendis ducimus, ex rerum voluptatem voluptatum excepturi!

              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--footer-->
    <section class="p-2">
      <div class="container mx-auto bg-gray-900 rounded-2xl p-2 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
        <div class="flex flex-col items-center justify-center">
          <img class="w-24 h-5" src="./assits/imgs/cars/logo2.png">
          <p class="text-xs text-gray-700 py-2">
            Lorem ipsum dolor sit amet consectetur, <br>adipisicing elit. Delectus, laboriosam!
            Lorem <i class="fa-solid fa-hand-holding-dollar fa-xs" style="color: rgb(255, 212, 59);"></i> <br> ipsum
            dolor adipisicing elit.<br> Quasi consequatur maiores dolores quod?
          </p>
          <div class="flex gap-5 py-1">
            <i class="fa-brands ring-2 p-3 rounded-2xl hover:bg-red-800 transform-view cursor-pointer  transition-all  fa-instagram fa-l"
              style="color: rgb(255, 212, 59);"></i>
            <i class="fa-brands ring-2 p-3 rounded-2xl hover:bg-blue-800 transform-view cursor-pointer transition-all fa-facebook-f fa-l"
              style="color: rgb(255, 212, 59);"></i>
            <i class="fa-brands ring-2 p-3 rounded-2xl hover:bg-green-600 transform-view  cursor-pointer transition-all fa-whatsapp fa-l"
              style="color: rgb(255, 212, 59);"></i>
          </div>
          <span class="text-xs text-gray-600">
            ©2026 DuruThemes. All rights reserved<i class="fa-solid px-1 fa-building-columns fa-xs"
              style="color: rgb(255, 212, 59);"></i>.
          </span>
        </div>
        <div class="flex flex-col items-center justify-center">
          <h1 class="text-white font-bold">
            Quick Links
          </h1>
          <ul class="list-disc ml-3 my-2">
            <li class="text-gray-500 hover:text-yellow-500 cursor-pointer transition-all">About</li>
            <li class="text-gray-500 hover:text-yellow-500 cursor-pointer transition-all">Cars</li>
            <li class="text-gray-500 hover:text-yellow-500 cursor-pointer transition-all">Car Types</li>
            <li class="text-gray-500 hover:text-yellow-500 cursor-pointer transition-all">Team</li>
            <li class="text-gray-500 hover:text-yellow-500 cursor-pointer transition-all">Contact</li>
          </ul>

        </div>
        <div class="flex flex-col items-center justify-center">
          <h1 class="text-white font-bold">
            Subscribe
          </h1>
          <p class="text-xs text-gray-500 py-3">
            Lorem ipsum dolor sit, amet consectetur adipisicing elit. Velit vel exercitationem sint quasi iusto qui
            odio.<i class="fa-solid fa-bug" style="color: rgb(255, 212, 59);"></i>
          </p>
          <div>
            <fieldset class="fieldset bg-base-200  rounded-box w-xs">

              <div class="join flex ring-4 rounded-2xl w-fit">
                <input type="text" class="input bg-amber-500  rounded-l-2xl placeholder-black join-item"
                  placeholder="Comment..." />
                <button
                  class="btn join-item rounded-r-2xl transition-all hover:bg-green-700 p-1 bg-amber-700 font-semibold">save</button>
              </div>
            </fieldset>
          </div>
        </div>
      </div>
    </section>
  <script src="main.js"></script>
</body>
</html>



import './bootstrap';
import AOS from 'aos';
import ClipboardJS from 'clipboard';
import hljs from 'highlight.js';
import Swal from 'sweetalert2';
import LazyToast from './lazytoast';

import 'aos/dist/aos.css';

/* window.onload = () => {
  setTimeout(() => {
    document.body.classList.remove('hidden');
  }, 400);
}; */

document.addEventListener('DOMContentLoaded', () => {
  AOS.init({
    duration: 800,
  });


  if (
    localStorage.getItem('color-theme') === 'dark' ||
    (!('color-theme' in localStorage) &&
      window.matchMedia('(prefers-color-scheme: dark)').matches)
  ) {
    document.documentElement.classList.add('dark');
  } else {
    document.documentElement.classList.remove('dark');
  }


  // begin header style change

  const header = document.querySelector('header');
  window.addEventListener('scroll', () => {
    if (window.scrollY < 100) {
      header.classList.remove('bg-white/70', 'shadow-sm', 'backdrop-blur-lg', 'dark:bg-slate-950/80');
      header.classList.add('border-none', 'backdrop-blur');
    } else {
      header.classList.remove('border-none', 'backdrop-blur');
      header.classList.add('bg-white/70', 'shadow-sm', 'backdrop-blur-lg', 'dark:bg-slate-950/80');
    }
  });

  // end header style change

  // begin Quick Menu Access
  const quickAccessBtn = document.querySelector('button[data-quick-access="click"]');
  const quickAccessCloseBtn = document.querySelector('button[data-quick-access="close"]');
  const quickAccessElem = document.querySelector('#quick-access');
  const dataListTrans = document.querySelectorAll('[data-list-translate]');

  dataListTrans.forEach((el, index) => {
    const direction = el.getAttribute('data-list-translate');

    // Set initial position based on the direction
    if (direction === '-x') {
      el.style.transform = 'translateX(-100%)';
    } else if (direction === 'x') {
      el.style.transform = 'translateX(100%)';
    } else if (direction === '-y') {
      el.style.transform = 'translateY(-100%)';
    } else if (direction === 'y') {
      el.style.transform = 'translateY(100%)';
    }

    el.style.opacity = '0';
    el.style.transition = `transform .5s ease ${index * 0.05}s, opacity .5s ease ${index * 0.05}s`;

    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          el.style.transform = 'translateX(0)';
          el.style.transform = 'translateY(0)';
          el.style.opacity = '1';
        }
      });
    });

    observer.observe(el);
  });

  function toggleQuickAccess() {
    if (quickAccessElem.classList.contains('hidden')) {
      quickAccessElem.classList.remove('hidden');

      setTimeout(function () {
        quickAccessElem.classList.remove('opacity-0');
      }, 10);
      document.body.classList.add('quick-access-active');
      document.body.classList.add('overflow-hidden');

    } else {
      quickAccessElem.classList.add('opacity-0');

      setTimeout(function () {
        quickAccessElem.classList.add('hidden');
      }, 300);
      document.body.classList.remove('quick-access-active');
      document.body.classList.remove('overflow-hidden');
    }

  }

  quickAccessBtn?.addEventListener('click', function () {
    toggleQuickAccess();
  });
  quickAccessCloseBtn?.addEventListener('click', function () {
    toggleQuickAccess();
  });
  // end Quick Menu Access


  //  begin time zone

  function realTime() {
    const now = new Date();
    const tahun = now.getFullYear();
    const bulan = now.getMonth() + 1
    const monthNames = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
    const hari = now.getDate();
    let jam = now.getHours();
    const menit = String(now.getMinutes()).padStart(2, '0');
    const detik = String(now.getSeconds()).padStart(2, '0');

    const ampm = jam >= 12 ? 'PM' : 'AM';
    jam = jam % 12 || 12;

    const clock = document.querySelector('#clock');
    if (clock) {
      clock.textContent = `${jam}:${menit}:${detik} ${ampm} - ${hari}/${bulan}/${tahun}`;
    }
    //const calenderClock = document.querySelector('#calender-clock');
    //if (calenderClock) {
    //calenderClock.textContent = `${hari} ${monthNames[bulan]} ${tahun}`;
    //}
  }

  realTime();
  setInterval(realTime, 1000);

  document.querySelector('#clock-zone').textContent = Intl.DateTimeFormat().resolvedOptions().timeZone;
  // end time zone


  // begin toggle dark mode

  const themeToggle = document.querySelectorAll('button[data-switch-theme]');
  const darkIcon = themeToggle[0].querySelector('svg[data-active-theme="dark"]');
  const lightIcon = themeToggle[0].querySelector('svg[data-active-theme="light"]');

  // Function to switch theme
  function switchTheme(theme) {
    if (theme === 'dark') {
      document.documentElement.classList.add('dark');
      themeToggle[0].setAttribute('data-switch-theme', 'dark');
      themeToggle[1].setAttribute('data-switch-theme', 'dark');
      darkIcon.classList.remove('hidden');
      lightIcon.classList.add('hidden');
      localStorage.setItem('color-theme', 'dark');
    } else {
      document.documentElement.classList.remove('dark');
      themeToggle[0].setAttribute('data-switch-theme', 'light');
      themeToggle[1].setAttribute('data-switch-theme', 'light');
      darkIcon.classList.add('hidden');
      lightIcon.classList.remove('hidden');
      localStorage.setItem('color-theme', 'light');
    }
  }

  // Load theme from localStorage or system preferences
  const userPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
  const savedTheme = localStorage.getItem('color-theme') || (userPrefersDark ? 'dark' : 'light');
  switchTheme(savedTheme);

  // Toggle theme on button click
  themeToggle.forEach(toggles => {
    toggles.addEventListener('click', function () {
      const currentTheme = themeToggle[0].getAttribute('data-switch-theme');
      const newTheme = currentTheme === 'light' ? 'dark' : 'light';
      switchTheme(newTheme);
    });
  });
  // end toggle dark mode


  // begin Shortcuts

  document.addEventListener('keydown', function (e) {

    if (e.key === "Q") {
      e.preventDefault();
      toggleQuickAccess();
    }


    if (e.ctrlKey && e.key === "d") {
      e.preventDefault();
      const themeToggle = document.querySelectorAll('button[data-switch-theme]');
      const currentTheme = themeToggle[0].getAttribute('data-switch-theme');
      const newTheme = currentTheme === 'light' ? 'dark' : 'light';
      switchTheme(newTheme);
    }

    if (e.ctrlKey && e.key === "f") {
      e.preventDefault();
      window.dispatchEvent(new CustomEvent('open-modal-search'));
    }

  })
  // end Shortcuts


  // begin LazyToast init

  const audioNotify = new Audio(document.body.getAttribute('data-audio-notify'));
  audioNotify.volume = 0.3;
  const toast = new LazyToast({
    duration: 4000,
    position: 'bottom-left',
  });
  function playN() {
    audioNotify.play();
  }

  // end LazyToast init


  //begin clipboardjs

  var clipboard = new ClipboardJS('.copy-link');
  clipboard.on('success', function (e) {
    toast.toast({
      style: `<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-sky-400" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M17 3.34a10 10 0 1 1 -14.995 8.984l-.005 -.324l.005 -.324a10 10 0 0 1 14.995 -8.336zm-1.8 10.946a1 1 0 0 0 -1.414 .014a2.5 2.5 0 0 1 -3.572 0a1 1 0 0 0 -1.428 1.4a4.5 4.5 0 0 0 6.428 0a1 1 0 0 0 -.014 -1.414zm-6.19 -5.286l-.127 .007a1 1 0 0 0 .117 1.993l.127 -.007a1 1 0 0 0 -.117 -1.993zm6 0l-.127 .007a1 1 0 0 0 .117 1.993l.127 -.007a1 1 0 0 0 -.117 -1.993z" stroke-width="0" fill="currentColor"></path></svg>`,
      title: 'Link Copied.',
      msg: 'Link copied to clipboard. You can paste it anywhere now.',
    });
    playN();
  });
  clipboard.on('error', function (e) {
    console.log(e);
  });
  //end clipboardjs

  // begin wishlist clickable

  /* const toggle_wishlist = document.getElementById('toggle_wishlist');
        toggle_wishlist.addEventListener('click', function(){
            toggle_wishlist.disabled = true;
            axios.get("/storage").then((res)=>{
                playN()
                toast.toast({
                    style: res.data.style ?? 'success',
                    title: res.data.title ?? res.data.status,
                    msg: res.data.message ?? 'Success toggle wishlist.',
                })
                if(res.data.wishlist=='added'){
                    toggle_wishlist.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary-400" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M6.979 3.074a6 6 0 0 1 4.988 1.425l.037 .033l.034 -.03a6 6 0 0 1 4.733 -1.44l.246 .036a6 6 0 0 1 3.364 10.008l-.18 .185l-.048 .041l-7.45 7.379a1 1 0 0 1 -1.313 .082l-.094 -.082l-7.493 -7.422a6 6 0 0 1 3.176 -10.215z" stroke-width="0" fill="currentColor"></path></svg>`;
                } else {
                    toggle_wishlist.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M19.5 12.572l-7.5 7.428l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572"></path></svg>`;
                }
                setTimeout(() => {
                    toggle_wishlist.disabled = false;
                }, 2000);
            }).catch((err)=>{
                playN()
                toast.toast({
                    style: err.response.data.style ?? 'error',
                    title: err.response.data.title ?? err.response.statusText,
                    msg: err.response.data.message ?? 'Something went wrong.',
                })
                setTimeout(() => {
                    toggle_wishlist.disabled = false;
                }, 2000);
            })
        })
 */
  //end wishlist


  // begin react button

  document.querySelectorAll('.btn-react').forEach(btn => {
    btn.addEventListener('click', (e) => {
      let reactType = e.currentTarget.querySelector('[data-react]')?.dataset.react;
      let blogId = e.currentTarget.querySelector('[data-blog-id]')?.dataset.blogId;

      fetch(`/blogs/react/${blogId}`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ react: reactType })
      }).then(res => res.json())
        .then(res => {
          if (res.success) {
            const countElem = document.querySelector(`#count-${reactType}`);
            countElem.textContent = parseInt(countElem.textContent || 0) + 1;
          } else if (res.type === 'limit') {
            showToast('Limit Reached.', 'You have reached the maximum limit of reactions for this article.', 'info');
          }
        }).catch(err => {
          //console.error(err);
          showToast('Error', 'Something went wrong. Please try again later.', 'error');
        });
    });
  });
  // end react button


  // begin download count

  document.querySelectorAll('.countd').forEach(el => {
    el.addEventListener('click', (e) => {
      e.preventDefault();
      const productId = el.getAttribute('data-product-id');
      const hrefloc = el.getAttribute('data-link');

      const isTelegramLink = /(?:t\.me|telegram\.me|tele\.me)/.test(hrefloc);

      const handleFetch = () => {
        fetch(`/products/countd/${productId}`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          },
          body: JSON.stringify({})
        }).then(res => res.json())
          .then(res => {
            if (res.success) {
              showToast('Success', 'Thank you for downloading.. Redirect in 2 seconds', 'success');
            }
            else if (res.type === 'limit') {
              showToast('Thank You!', 'You\'re so interested in this product.', 'info');
            }
          })
          .catch(() => {
            showToast('Error', 'Something went wrong.', 'error');
          });
      };

      if (isTelegramLink) {
        Swal.fire({
          title: 'Priv8 Link',
          html: 'You must first subscribe or join our Telegram channel at <a href="https://t.me/xploitpriv" class="text-primary-500 hover:text-primary-600">https://t.me/xploitpriv</a> to access this link. After joining, please try again and click <code class="text-secondary-500 mx-0.5">\'Ready to Go\'</code> to download the files. Want to continue?',
          icon: 'warning',
          position: 'top',
          showCancelButton: true,
          confirmButtonText: 'Ready to go',
          cancelButtonText: 'I\'m not interested'
        }).then((result) => {
          if (result.isConfirmed) {
            handleFetch();
            setTimeout(() => {
              window.open(hrefloc, '_blank');
            }, 2000);
          }
        });
      } else {
        handleFetch();
        setTimeout(() => {
          window.open(hrefloc, '_blank');
        }, 2000);
      }
    });
  });


  // end download count


  function showToast(title, msg, style = 'info') {
    if (typeof toast !== 'undefined') {
      toast.toast({ style, title, msg });
      playN();
    } else {
      alert(`${title}: ${msg}`);
    }
  }


  // begin highlight.js

  hljs.highlightAll();
  document.querySelectorAll('pre').forEach((preElement) => {
    const firstDivElement = document.createElement('div');
    firstDivElement.className = 'overflow-hidden rounded-md shadow-2xl mb-3 border dark:border-none';
    preElement.parentElement.insertBefore(firstDivElement, preElement);
    const additionalCodeDiv = document.createElement('div');
    additionalCodeDiv.className = 'bg-slate-100 dark:bg-slate-700 flex items-center py-3 px-3 gap-x-1';
    additionalCodeDiv.innerHTML = '<div class="p-[5px] bg-red-600 inline-block rounded-full"></div><div class="p-[5px] bg-yellow-600 inline-block rounded-full"></div><div class="p-[5px] bg-green-600 inline-block rounded-full"></div>';
    firstDivElement.appendChild(additionalCodeDiv);
    firstDivElement.appendChild(preElement);
  });
  // end highlight.js


  //  begin typing effect on modal search

  const input = document.querySelector('.modal-container input');
  const texts = ["tools hacking", "web scanner", "ftp bruteforce", "email validator"];
  let currentText = 0;
  let charIndex = 0;
  let timeoutId;

  function typePlaceholder() {
    if (!input || document.activeElement === input) return;

    if (charIndex <= texts[currentText].length) {
      input.placeholder = texts[currentText].substring(0, charIndex++);
      timeoutId = setTimeout(typePlaceholder, 100);
    } else {
      timeoutId = setTimeout(() => {
        charIndex = 0;
        currentText = (currentText + 1) % texts.length;
        typePlaceholder();
      }, 2000);
    }
  }

  // Start typing initially
  typePlaceholder();

  // Clear animation on focus
  input?.addEventListener('focus', () => {
    clearTimeout(timeoutId);
    input.placeholder = '';
  });

  // Resume only if input is empty
  input?.addEventListener('blur', () => {
    if (input.value === '') {
      charIndex = 0;
      typePlaceholder();
    }
  });
  // end typing effect on modal search


  // begin modal search toggle
  /* const searchButton = document.querySelector('[data-btn-search]'); // Menargetkan tombol pencarian
  const modal = document.getElementById('modal-search'); // Menargetkan modal
  const modalOverlay = modal.querySelector('.modal-overlay'); // Menargetkan elemen overlay modal
  const modalContainer = modal.querySelector('.modal-container'); // Menargetkan elemen overlay modal
  */
  // Fungsi untuk toggle modal
  /* function toggleModal() {
    const isHidden = modal.classList.contains('hidden');
  
    if (isHidden) {
      modal.classList.remove('hidden');
      modal.classList.add('flex');
      modalOverlay.classList.remove('opacity-0');
      modalContainer.classList.remove('opacity-0');
      modalContainer.classList.remove('-translate-y-4');
    } else {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
      modalOverlay.classList.add('opacity-0');
      modalContainer.classList.add('opacity-0');
      modalContainer.classList.add('-translate-y-4');
    }
  }
  
  // Event listener untuk membuka modal ketika tombol diklik
  searchButton.addEventListener('click', toggleModal);
  */
  // Menutup modal dengan menekan tombol Escape
  /* document.addEventListener('keydown', function (event) {
    if (event.key === "Escape") {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
      modalOverlay.classList.add('opacity-0');
      modalContainer.classList.add('opacity-0');
      modalContainer.classList.add('-translate-y-4');
    }
  }); */

  // end modal search toggle


  // begin Product Tag Animation

  let productTagAvs = document.querySelectorAll('#productTagAv');

  if (productTagAvs) {
    productTagAvs.forEach(container => {
      // Find all tag items within the current container
      let tags = container.querySelectorAll('.product-tag-item');
      let index = 0;

      function showTagWithDelay() {
        // Hide all tags except the current one
        tags.forEach((tag, idx) => {
          tag.style.display = idx === index ? 'block' : 'none';
        });

        // Move to the next index, loop back to 0 if at the end
        index = (index + 1) % tags.length;

        // Call this function again after 1 second (1000ms)
        setTimeout(showTagWithDelay, 1000);
      }

      // Start the loop for the current container
      showTagWithDelay();
    });
  }
  // end Product Tag Animation

});

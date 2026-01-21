document.addEventListener("DOMContentLoaded", () => {

  const playBtn = document.getElementById("playPause");
  const muteBtn = document.getElementById("muteToggle");

  if (!playBtn || !muteBtn) return;

  function frame() {
    return document.getElementById("musicFrame")?.contentWindow;
  }

  /* restore icons */
  let playing = localStorage.getItem("musicPlaying") !== "false";
  let muted   = localStorage.getItem("musicMuted") === "true";

  playBtn.textContent = playing ? "⏸️" : "▶️";
  muteBtn.textContent = muted ? "🔇" : "🔊";

  playBtn.addEventListener("click", () => {
    playing = !playing;
    frame()?.postMessage(playing ? "PLAY" : "PAUSE","*");
    localStorage.setItem("musicPlaying", playing);
    playBtn.textContent = playing ? "⏸️" : "▶️";
  });

  muteBtn.addEventListener("click", () => {
    muted = !muted;
    frame()?.postMessage(muted ? "MUTE" : "UNMUTE","*");
    localStorage.setItem("musicMuted", muted);
    muteBtn.textContent = muted ? "🔇" : "🔊";
  });

});

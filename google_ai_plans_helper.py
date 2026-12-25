#!/usr/bin/env python3
"""Google AI Plans Helper.

Aplikasi CLI berbasis Python 3.9+ standard library untuk memeriksa lingkungan,
menampilkan daftar paket resmi Google AI, membuka halaman langganan resmi,
dan mengelola profil preferensi lokal secara aman.
"""

from __future__ import annotations

import argparse
import ctypes
import json
import os
import platform
import re
import shutil
import sys
import textwrap
import time
import unicodedata
import urllib.error
import urllib.request
import webbrowser
from dataclasses import dataclass
from datetime import datetime
from pathlib import Path
from typing import Any, Dict, List, Optional, Sequence, Tuple

APP_NAME = "Google AI Plans Helper"
APP_VERSION = "1.0.0"
OFFICIAL_SUBSCRIPTIONS_URL = "https://gemini.google/id/subscriptions/?hl=id"
PROFILE_PATH = Path.home() / ".google_ai_plans_profile.json"
HTTP_TIMEOUT_SECONDS = 8
MAX_HISTORY_ITEMS = 10

ANSI_RE = re.compile(r"\x1b\[[0-9;]*[A-Za-z]")


@dataclass(frozen=True)
class PlanInfo:
    """Representasi paket resmi Google AI."""

    key: str
    name: str
    price: str
    summary: str
    url: str


PLANS: Tuple[PlanInfo, ...] = (
    PlanInfo(
        key="plus",
        name="Google AI Plus",
        price="Rp75.000/bulan",
        summary="Akses tambahan fitur AI harian dan batas penggunaan lebih lega untuk kebutuhan pribadi.",
        url=OFFICIAL_SUBSCRIPTIONS_URL,
    ),
    PlanInfo(
        key="pro",
        name="Google AI Pro",
        price="Rp309.000/bulan",
        summary="Paket produktivitas utama dengan kapasitas model lebih tinggi dan integrasi layanan Google.",
        url=OFFICIAL_SUBSCRIPTIONS_URL,
    ),
    PlanInfo(
        key="ultra",
        name="Google AI Ultra",
        price="Mulai Rp1.579.000/bulan",
        summary="Akses tingkat tertinggi dengan batas pemakaian paling besar untuk beban kerja intensif.",
        url=OFFICIAL_SUBSCRIPTIONS_URL,
    ),
)

PLAN_MAP: Dict[str, PlanInfo] = {plan.key: plan for plan in PLANS}

DEFAULT_PROFILE: Dict[str, Any] = {
    "display_name": "Pengguna",
    "account_label": "Pribadi",
    "favorite_plan": "",
    "color_preference": "auto",
    "last_opened_plan": "",
    "last_opened_at": "",
    "history": [],
}


def strip_ansi(text: str) -> str:
    """Hapus seluruh kode escape ANSI dari teks."""
    return ANSI_RE.sub("", text)


def char_width(ch: str) -> int:
    """Hitung lebar tampilan terminal satu karakter Unicode."""
    if not ch or unicodedata.combining(ch):
        return 0
    if unicodedata.east_asian_width(ch) in ("W", "F"):
        return 2
    return 1


def visible_width(text: str) -> int:
    """Hitung lebar tampilan teks bersih tanpa kode ANSI."""
    clean = strip_ansi(text)
    return sum(char_width(ch) for ch in clean)


def truncate_plain(text: str, max_width: int) -> str:
    """Potong teks polos agar tidak melebihi batas lebar kolom."""
    if max_width <= 0:
        return ""
    if visible_width(text) <= max_width:
        return text
    ellipsis = "..." if max_width >= 4 else "."
    ellipsis_w = visible_width(ellipsis)
    out: List[str] = []
    width = 0
    for ch in text:
        cw = char_width(ch)
        if width + cw + ellipsis_w > max_width:
            break
        out.append(ch)
        width += cw
    return "".join(out).rstrip() + ellipsis


def wrap_plain(text: str, max_width: int) -> List[str]:
    """Bungkus teks polos panjang dengan aman agar tidak memecah bingkai."""
    if max_width <= 1:
        return [truncate_plain(text, max(1, max_width))]

    lines: List[str] = []
    paragraphs = text.splitlines() or [""]
    for paragraph in paragraphs:
        if not paragraph.strip():
            lines.append("")
            continue
        raw_wrapped = textwrap.wrap(
            paragraph,
            width=max_width,
            break_long_words=True,
            break_on_hyphens=False,
        )
        for chunk in raw_wrapped:
            if visible_width(chunk) <= max_width:
                lines.append(chunk)
            else:
                # Pecah per karakter bila terdapat karakter wide (CJK/simbol lebar)
                buf: List[str] = []
                w = 0
                for ch in chunk:
                    cw = char_width(ch)
                    if w + cw > max_width and buf:
                        lines.append("".join(buf))
                        buf = [ch]
                        w = cw
                    else:
                        buf.append(ch)
                        w += cw
                if buf:
                    lines.append("".join(buf))
    return lines or [""]


def supports_unicode_box() -> bool:
    """Deteksi apakah terminal stdout mampu mencetak karakter box-drawing UTF-8."""
    encoding = getattr(sys.stdout, "encoding", None) or ""
    if not encoding:
        return False
    try:
        "╭─╮│╰╯├┤".encode(encoding)
        return True
    except (LookupError, UnicodeEncodeError):
        return False


def enable_windows_ansi() -> Tuple[bool, str]:
    """Aktifkan Virtual Terminal Processing ANSI pada Windows Console."""
    if os.name != "nt":
        return True, "Non-Windows (ANSI native)"
    try:
        kernel32 = ctypes.windll.kernel32
        std_out_handle = -11
        enable_vt = 0x0004
        handle = kernel32.GetStdHandle(std_out_handle)
        if handle in (0, -1):
            return False, "Handle stdout Windows tidak valid"
        mode = ctypes.c_uint32()
        if not kernel32.GetConsoleMode(handle, ctypes.byref(mode)):
            return False, "Stdout bukan Windows Console interaktif"
        if mode.value & enable_vt:
            return True, "ANSI Windows sudah aktif"
        if not kernel32.SetConsoleMode(handle, mode.value | enable_vt):
            return False, "Gagal mengaktifkan mode VT Windows"
        return True, "ANSI Windows berhasil diaktifkan"
    except Exception as exc:
        return False, f"Gagal cek ANSI Windows: {exc}"


class Style:
    """Pengelola warna ANSI dan bingkai Unicode/ASCII."""

    RESET = "\033[0m"
    BOLD = "\033[1m"
    DIM = "\033[90m"
    BLUE = "\033[94m"
    CYAN = "\033[96m"
    GREEN = "\033[92m"
    YELLOW = "\033[93m"
    RED = "\033[91m"

    def __init__(self, use_color: bool, use_unicode: bool, width: int) -> None:
        self.use_color = use_color
        self.use_unicode = use_unicode
        self.width = width

        if use_unicode:
            self.tl, self.tr = "╭", "╮"
            self.bl, self.br = "╰", "╯"
            self.h, self.v = "─", "│"
            self.ml, self.mr = "├", "┤"
            self.bullet = "•"
        else:
            self.tl, self.tr = "+", "+"
            self.bl, self.br = "+", "+"
            self.h, self.v = "-", "|"
            self.ml, self.mr = "+", "+"
            self.bullet = "*"

    def color(self, text: str, *codes: str) -> str:
        """Bungkus teks dengan kode ANSI bila warna aktif."""
        if not self.use_color or not codes:
            return text
        return f"{''.join(codes)}{text}{self.RESET}"

    def blue(self, text: str) -> str:
        return self.color(text, self.BLUE)

    def cyan(self, text: str, bold: bool = False) -> str:
        return self.color(text, self.BOLD, self.CYAN) if bold else self.color(text, self.CYAN)

    def green(self, text: str, bold: bool = False) -> str:
        return self.color(text, self.BOLD, self.GREEN) if bold else self.color(text, self.GREEN)

    def yellow(self, text: str, bold: bool = False) -> str:
        return self.color(text, self.BOLD, self.YELLOW) if bold else self.color(text, self.YELLOW)

    def red(self, text: str, bold: bool = False) -> str:
        return self.color(text, self.BOLD, self.RED) if bold else self.color(text, self.RED)

    def dim(self, text: str) -> str:
        return self.color(text, self.DIM)

    def bold(self, text: str) -> str:
        return self.color(text, self.BOLD)

    @property
    def inner_width(self) -> int:
        # Lebar konten di dalam "│ " dan " │"
        return max(20, self.width - 4)

    def top_border(self, title: str = "") -> str:
        inner_total = self.width - 2
        if not title:
            return self.blue(f"{self.tl}{self.h * inner_total}{self.tr}")
        max_title = max(8, inner_total - 4)
        clean_title = truncate_plain(title, max_title)
        title_block = f" {clean_title} "
        rem = max(0, inner_total - visible_width(title_block) - 1)
        left_part = self.blue(f"{self.tl}{self.h}")
        mid_part = self.cyan(title_block, bold=True)
        right_part = self.blue(f"{self.h * rem}{self.tr}")
        return f"{left_part}{mid_part}{right_part}"

    def divider(self) -> str:
        inner_total = self.width - 2
        return self.blue(f"{self.ml}{self.h * inner_total}{self.mr}")

    def bottom_border(self) -> str:
        inner_total = self.width - 2
        return self.blue(f"{self.bl}{self.h * inner_total}{self.br}")

    def row(self, styled_text: str = "") -> str:
        """Cetak satu baris di dalam bingkai dengan penjajaran garis kanan presisi."""
        w = visible_width(styled_text)
        if w > self.inner_width:
            # Jika teks ber-ANSI tetap melampaui lebar, potong teks polosnya dengan aman
            styled_text = truncate_plain(strip_ansi(styled_text), self.inner_width)
            w = visible_width(styled_text)
        pad = " " * max(0, self.inner_width - w)
        return f"{self.blue(self.v)} {styled_text}{pad} {self.blue(self.v)}"

    def rows_wrapped(
        self,
        plain_text: str,
        color_fn: Optional[Any] = None,
        prefix: str = "",
        subsequent_prefix: str = "",
    ) -> List[str]:
        """Bungkus teks panjang menjadi beberapa baris rapi di dalam bingkai."""
        first_w = max(10, self.inner_width - visible_width(prefix))
        next_w = max(10, self.inner_width - visible_width(subsequent_prefix))

        wrapped = wrap_plain(plain_text, min(first_w, next_w))
        output: List[str] = []
        for idx, line in enumerate(wrapped):
            pfx = prefix if idx == 0 else subsequent_prefix
            content = color_fn(line) if color_fn else line
            output.append(self.row(f"{pfx}{content}"))
        return output

    def kv_rows(
        self,
        label: str,
        value: str,
        label_width: int = 16,
        value_color_fn: Optional[Any] = None,
    ) -> List[str]:
        """Format pasangan kunci-nilai yang otomatis terbungkus rapi."""
        clean_label = truncate_plain(label, label_width)
        pad_label = clean_label + (" " * max(0, label_width - visible_width(clean_label)))
        prefix = f"{self.dim(pad_label)} : "
        subsequent = " " * (label_width + 3)
        return self.rows_wrapped(
            value,
            color_fn=value_color_fn,
            prefix=prefix,
            subsequent_prefix=subsequent,
        )

    def print_box(self, title: str, lines: Sequence[str]) -> None:
        print(self.top_border(title))
        for line in lines:
            print(line)
        print(self.bottom_border())


def detect_box_width() -> int:
    """Tentukan lebar bingkai adaptif berdasarkan ukuran terminal."""
    cols = shutil.get_terminal_size(fallback=(78, 24)).columns
    return max(54, min(84, cols - 2))


def should_use_color(
    cli_no_color: bool,
    color_pref: str,
    win_ansi_ok: bool,
) -> Tuple[bool, str]:
    """Tentukan apakah warna ANSI diaktifkan sesuai aturan NO_COLOR, CLI, dan profil."""
    if cli_no_color:
        return False, "Dinonaktifkan oleh argumen --no-color"
    no_color_env = os.environ.get("NO_COLOR")
    if no_color_env is not None and no_color_env != "":
        return False, "Dinonaktifkan oleh variabel lingkungan NO_COLOR"
    if color_pref == "never":
        return False, "Dinonaktifkan oleh preferensi profil (never)"
    if os.name == "nt" and not win_ansi_ok:
        if color_pref == "always":
            return False, "Terminal Windows tidak mendukung ANSI VT"
        return False, "Mode VT Windows tidak aktif"
    if color_pref == "always":
        return True, "Diaktifkan oleh preferensi profil (always)"
    if sys.stdout.isatty():
        return True, "Aktif otomatis (TTY terdeteksi)"
    return False, "Non-TTY (piped/redirect), warna otomatis mati"


def format_timestamp(iso_str: str) -> str:
    """Format timestamp ISO menjadi string lokal yang mudah dibaca."""
    if not iso_str:
        return "Belum pernah"
    try:
        dt = datetime.fromisoformat(iso_str)
        return dt.strftime("%Y-%m-%d %H:%M:%S")
    except ValueError:
        return iso_str


def plan_display_name(plan_key: str) -> str:
    """Ambil nama resmi paket dari kuncinya."""
    plan = PLAN_MAP.get(plan_key)
    return f"{plan.name} ({plan.price})" if plan else "Belum dipilih"


class ProfileStore:
    """Penyimpanan profil lokal JSON tanpa kredensial sensitif."""

    def __init__(self, path: Path = PROFILE_PATH) -> None:
        self.path = path
        self.last_warning: str = ""

    def load(self) -> Dict[str, Any]:
        """Muat profil dari disk dengan sanitasi ketat."""
        profile = self._fresh_default()
        self.last_warning = ""
        if not self.path.exists():
            return profile
        try:
            raw = self.path.read_text(encoding="utf-8")
            data = json.loads(raw)
            if not isinstance(data, dict):
                self.last_warning = "Format file profil tidak valid, menggunakan nilai bawaan."
                return profile
        except (OSError, json.JSONDecodeError) as exc:
            self.last_warning = f"Gagal membaca profil ({exc}), menggunakan nilai bawaan."
            return profile

        display_name = str(data.get("display_name", profile["display_name"])).strip()
        account_label = str(data.get("account_label", profile["account_label"])).strip()
        favorite_plan = str(data.get("favorite_plan", "")).strip().lower()
        if "color_preference" in data:
            color_pref = str(data.get("color_preference", "auto")).strip().lower()
        elif isinstance(data.get("use_color"), bool):
            color_pref = "auto" if data["use_color"] else "never"
        else:
            color_pref = "auto"
        last_opened_plan = str(data.get("last_opened_plan", "")).strip().lower()
        last_opened_at = str(data.get("last_opened_at", "")).strip()
        if last_opened_plan == "-":
            last_opened_plan = ""
        if last_opened_at == "-":
            last_opened_at = ""

        profile["display_name"] = display_name[:32] if display_name else "Pengguna"
        profile["account_label"] = account_label[:32] if account_label else "Pribadi"
        profile["favorite_plan"] = favorite_plan if favorite_plan in PLAN_MAP else ""
        profile["color_preference"] = color_pref if color_pref in ("auto", "always", "never") else "auto"
        profile["last_opened_plan"] = last_opened_plan if last_opened_plan in PLAN_MAP else ""
        profile["last_opened_at"] = last_opened_at

        history_raw = data.get("history", [])
        clean_history: List[Dict[str, str]] = []
        if isinstance(history_raw, list):
            for entry in history_raw[:MAX_HISTORY_ITEMS]:
                if not isinstance(entry, dict):
                    continue
                p_key = str(entry.get("plan", "")).strip().lower()
                if p_key not in PLAN_MAP:
                    continue
                clean_history.append(
                    {
                        "plan": p_key,
                        "url": str(entry.get("url", OFFICIAL_SUBSCRIPTIONS_URL)),
                        "opened_at": str(entry.get("opened_at", "")),
                    }
                )
        profile["history"] = clean_history
        return profile

    def save(self, profile: Dict[str, Any]) -> Tuple[bool, str]:
        """Simpan profil secara atomik ke file JSON lokal."""
        safe_data = {
            "display_name": str(profile.get("display_name", "Pengguna")).strip()[:50] or "Pengguna",
            "account_label": str(profile.get("account_label", "Pribadi")).strip()[:30] or "Pribadi",
            "favorite_plan": profile.get("favorite_plan", "") if profile.get("favorite_plan") in PLAN_MAP else "",
            "color_preference": profile.get("color_preference", "auto")
            if profile.get("color_preference") in ("auto", "always", "never")
            else "auto",
            "last_opened_plan": profile.get("last_opened_plan", "")
            if profile.get("last_opened_plan") in PLAN_MAP
            else "",
            "last_opened_at": str(profile.get("last_opened_at", "")),
            "history": list(profile.get("history", []))[:MAX_HISTORY_ITEMS],
        }
        tmp_path = self.path.with_suffix(".json.tmp")
        try:
            self.path.parent.mkdir(parents=True, exist_ok=True)
            tmp_path.write_text(
                json.dumps(safe_data, ensure_ascii=False, indent=2) + "\n",
                encoding="utf-8",
            )
            os.replace(tmp_path, self.path)
            return True, f"Profil tersimpan di {self.path}"
        except OSError as exc:
            try:
                if tmp_path.exists():
                    tmp_path.unlink()
            except OSError:
                pass
            return False, f"Gagal menyimpan profil: {exc}"

    def reset(self) -> Tuple[Dict[str, Any], bool, str]:
        """Kembalikan profil ke nilai bawaan dan simpan."""
        fresh = self._fresh_default()
        ok, msg = self.save(fresh)
        return fresh, ok, msg

    def record_open(self, profile: Dict[str, Any], plan_key: str, url: str) -> Tuple[bool, str]:
        """Catat riwayat paket dan waktu terakhir membuka halaman resmi."""
        now_iso = datetime.now().astimezone().isoformat(timespec="seconds")
        profile["last_opened_plan"] = plan_key
        profile["last_opened_at"] = now_iso
        history = list(profile.get("history", []))
        history.insert(0, {"plan": plan_key, "url": url, "opened_at": now_iso})
        profile["history"] = history[:MAX_HISTORY_ITEMS]
        return self.save(profile)

    @staticmethod
    def _fresh_default() -> Dict[str, Any]:
        return {
            "display_name": DEFAULT_PROFILE["display_name"],
            "account_label": DEFAULT_PROFILE["account_label"],
            "favorite_plan": DEFAULT_PROFILE["favorite_plan"],
            "color_preference": DEFAULT_PROFILE["color_preference"],
            "last_opened_plan": DEFAULT_PROFILE["last_opened_plan"],
            "last_opened_at": DEFAULT_PROFILE["last_opened_at"],
            "history": [],
        }


class GoogleAIPlansHelper:
    """Pengendali utama aplikasi CLI Google AI Plans Helper."""

    def __init__(self, cli_no_color: bool = False, debug: bool = False) -> None:
        self.cli_no_color = cli_no_color
        self.debug = debug
        self.store = ProfileStore()
        self.profile = self.store.load()
        self.win_ansi_ok, self.win_ansi_note = enable_windows_ansi()
        self.unicode_ok = supports_unicode_box()
        self.color_reason = ""
        self.style = self._build_style()

    def _build_style(self) -> Style:
        use_color, reason = should_use_color(
            cli_no_color=self.cli_no_color,
            color_pref=str(self.profile.get("color_preference", "auto")),
            win_ansi_ok=self.win_ansi_ok,
        )
        self.color_reason = reason
        return Style(
            use_color=use_color,
            use_unicode=self.unicode_ok,
            width=detect_box_width(),
        )

    def refresh_style(self) -> None:
        self.style = self._build_style()

    def debug_log(self, message: str) -> None:
        if self.debug:
            print(self.style.yellow(f"[DEBUG] {message}"))

    def detect_default_browser(self) -> Tuple[bool, str, str]:
        """Deteksi browser default melalui webbrowser.get()."""
        try:
            browser = webbrowser.get()
            b_name = getattr(browser, "name", "") or browser.__class__.__name__
            b_cls = browser.__class__.__name__
            return True, b_name, f"Controller: {b_cls} (name={b_name!r})"
        except webbrowser.Error as exc:
            return False, "Tidak terdeteksi", f"webbrowser.Error: {exc}"

    def check_http_connectivity(self) -> Tuple[bool, str, str]:
        """Periksa konektivitas HTTP ke halaman resmi langganan Google AI."""
        headers = {
            "User-Agent": f"GoogleAIPlansHelper/{APP_VERSION} (Python/{platform.python_version()})",
            "Accept": "text/html,application/xhtml+xml;q=0.9,*/*;q=0.8",
        }
        start = time.monotonic()
        last_debug = ""

        for method in ("HEAD", "GET"):
            req = urllib.request.Request(
                OFFICIAL_SUBSCRIPTIONS_URL,
                headers=headers,
                method=method,
            )
            try:
                with urllib.request.urlopen(req, timeout=HTTP_TIMEOUT_SECONDS) as resp:
                    elapsed_ms = int((time.monotonic() - start) * 1000)
                    status = getattr(resp, "status", None) or resp.getcode()
                    final_url = resp.geturl()
                    return (
                        True,
                        f"Terhubung (HTTP {status}, {elapsed_ms} ms)",
                        f"Method={method}, final_url={final_url}",
                    )
            except urllib.error.HTTPError as exc:
                elapsed_ms = int((time.monotonic() - start) * 1000)
                last_debug = f"Method={method}, HTTPError={exc.code} {exc.reason}"
                if method == "HEAD" and exc.code in (403, 405, 501):
                    continue
                if 200 <= exc.code < 400:
                    return True, f"Terhubung (HTTP {exc.code}, {elapsed_ms} ms)", last_debug
                return False, f"Respons HTTP {exc.code} ({exc.reason})", last_debug
            except urllib.error.URLError as exc:
                elapsed_ms = int((time.monotonic() - start) * 1000)
                return (
                    False,
                    f"Gagal terhubung ({exc.reason})",
                    f"Method={method}, elapsed={elapsed_ms} ms, URLError={exc!r}",
                )
            except TimeoutError:
                return False, f"Waktu tunggu habis (> {HTTP_TIMEOUT_SECONDS} detik)", f"Method={method}, timeout"
            except Exception as exc:
                return False, f"Galat jaringan: {exc}", f"Method={method}, exception={exc!r}"

        return False, "Tidak dapat memverifikasi koneksi HTTP", last_debug

    # ------------------------------------------------------------------
    # Fitur 1: Pemeriksa Lingkungan
    # ------------------------------------------------------------------
    def action_check_environment(self) -> None:
        self.refresh_style()
        s = self.style

        py_ver = f"Python {platform.python_version()} ({platform.python_implementation()})"
        os_info = f"{platform.system()} {platform.release()} ({platform.machine()})"
        browser_ok, browser_label, browser_dbg = self.detect_default_browser()
        http_ok, http_label, http_dbg = self.check_http_connectivity()

        lines: List[str] = []
        lines.extend(s.kv_rows("Versi Python", py_ver, value_color_fn=s.green))
        lines.extend(s.kv_rows("Sistem Operasi", os_info))
        lines.extend(
            s.kv_rows(
                "Browser Default",
                browser_label,
                value_color_fn=s.green if browser_ok else s.yellow,
            )
        )
        lines.extend(
            s.kv_rows(
                "Cek Koneksi",
                http_label,
                value_color_fn=s.green if http_ok else s.red,
            )
        )
        lines.extend(s.kv_rows("Target URL", OFFICIAL_SUBSCRIPTIONS_URL, value_color_fn=s.dim))
        lines.append(s.divider())
        lines.extend(
            s.kv_rows(
                "Terminal",
                f"Encoding={getattr(sys.stdout, 'encoding', 'unknown')} | "
                f"Box={'Unicode' if s.use_unicode else 'ASCII'} | "
                f"Warna={'Aktif' if s.use_color else 'Nonaktif'}",
                value_color_fn=s.dim,
            )
        )

        if self.debug:
            lines.append(s.divider())
            dbg_pfx = s.yellow("[DEBUG] ")
            dbg_sub = " " * 8
            lines.extend(s.rows_wrapped(f"ANSI: {self.color_reason} ({self.win_ansi_note})", color_fn=s.yellow, prefix=dbg_pfx, subsequent_prefix=dbg_sub))
            lines.extend(s.rows_wrapped(f"Browser: {browser_dbg}", color_fn=s.yellow, prefix=dbg_pfx, subsequent_prefix=dbg_sub))
            lines.extend(s.rows_wrapped(f"HTTP: {http_dbg}", color_fn=s.yellow, prefix=dbg_pfx, subsequent_prefix=dbg_sub))
            lines.extend(s.rows_wrapped(f"Profil: {self.store.path}", color_fn=s.yellow, prefix=dbg_pfx, subsequent_prefix=dbg_sub))

        s.print_box("Pemeriksa Lingkungan", lines)

    # ------------------------------------------------------------------
    # Fitur 2: Daftar Paket Resmi
    # ------------------------------------------------------------------
    def action_list_plans(self) -> None:
        self.refresh_style()
        s = self.style
        fav_key = self.profile.get("favorite_plan", "")

        lines: List[str] = []
        for idx, plan in enumerate(PLANS):
            is_fav = plan.key == fav_key
            badge = s.cyan(" [TARGET/FAVORIT]", bold=True) if is_fav else ""
            header_text = f"{s.cyan(plan.name, bold=True)}  {s.green(plan.price, bold=True)}{badge}"
            # Pastikan bila layar sempit tidak melebihi inner_width
            if visible_width(header_text) <= s.inner_width:
                lines.append(s.row(header_text))
            else:
                lines.extend(s.rows_wrapped(plan.name, color_fn=lambda t: s.cyan(t, bold=True)))
                price_line = f"{plan.price}{' [TARGET/FAVORIT]' if is_fav else ''}"
                lines.extend(s.rows_wrapped(price_line, color_fn=lambda t: s.green(t, bold=True)))

            lines.extend(
                s.rows_wrapped(
                    plan.summary,
                    prefix=f"  {s.dim(s.bullet)} ",
                    subsequent_prefix="    ",
                )
            )
            lines.extend(
                s.rows_wrapped(
                    f"Perintah cepat: --open {plan.key}",
                    color_fn=s.dim,
                    prefix="    ",
                    subsequent_prefix="    ",
                )
            )
            if idx < len(PLANS) - 1:
                lines.append(s.divider())

        lines.append(s.divider())
        lines.extend(
            s.rows_wrapped(
                "Catatan: Harga, ketersediaan wilayah, dan penawaran masa coba (trial) final mengikuti halaman dan akun resmi Google Anda.",
                color_fn=s.yellow,
                prefix=s.yellow("! "),
                subsequent_prefix="  ",
            )
        )
        lines.extend(
            s.rows_wrapped(
                "Aplikasi ini tidak memeriksa status trial akun otomatis dan tidak meminta kredensial Google Anda.",
                color_fn=s.dim,
                prefix="  ",
                subsequent_prefix="  ",
            )
        )

        s.print_box("Daftar Paket Resmi Google AI", lines)

    # ------------------------------------------------------------------
    # Fitur 3: Pembuka Halaman Resmi
    # ------------------------------------------------------------------
    def action_open_plan(self, plan_key: str) -> None:
        self.refresh_style()
        s = self.style
        key = plan_key.strip().lower()
        plan = PLAN_MAP.get(key)
        if not plan:
            lines = s.rows_wrapped(
                f"Paket '{plan_key}' tidak dikenal. Pilih salah satu: plus, pro, atau ultra.",
                color_fn=s.red,
            )
            s.print_box("Paket Tidak Valid", lines)
            return

        opened = False
        error_detail = ""
        try:
            browser = webbrowser.get()
            self.debug_log(f"Membuka {plan.url} lewat {browser.__class__.__name__}")
            opened = bool(browser.open(plan.url, new=2))
            if not opened:
                error_detail = "Controller browser mengembalikan status False."
        except Exception as exc:
            opened = False
            error_detail = str(exc)
            self.debug_log(f"Gagal membuka browser: {exc!r}")

        saved_ok, save_msg = self.store.record_open(self.profile, plan.key, plan.url)

        lines: List[str] = []
        lines.extend(s.kv_rows("Paket Dipilih", f"{plan.name} ({plan.price})", value_color_fn=s.green))
        lines.extend(s.kv_rows("URL Resmi", plan.url, value_color_fn=s.cyan))

        if opened:
            lines.extend(
                s.kv_rows(
                    "Status Browser",
                    "Halaman langganan resmi Google berhasil dibuka di browser default.",
                    value_color_fn=s.green,
                )
            )
        else:
            lines.extend(
                s.kv_rows(
                    "Status Browser",
                    "Browser gagal dibuka otomatis. Salin tautan resmi berikut secara manual:",
                    value_color_fn=s.yellow,
                )
            )
            lines.extend(s.rows_wrapped(plan.url, color_fn=lambda t: s.cyan(t, bold=True), prefix="  -> ", subsequent_prefix="     "))
            if error_detail and self.debug:
                lines.extend(s.rows_wrapped(f"Detail: {error_detail}", color_fn=s.yellow, prefix=s.yellow("[DEBUG] ")))

        lines.append(s.divider())
        lines.extend(
            s.kv_rows(
                "Riwayat Profil",
                "Tersimpan ke profil lokal." if saved_ok else save_msg,
                value_color_fn=s.dim if saved_ok else s.yellow,
            )
        )
        lines.extend(
            s.rows_wrapped(
                "Lanjutkan pemeriksaan harga, kelayakan trial, dan pembayaran langsung di halaman resmi Google.",
                color_fn=s.dim,
            )
        )

        s.print_box("Buka Halaman Resmi Google AI", lines)

    # ------------------------------------------------------------------
    # Fitur 4: Profil Lokal (Lihat, Ubah, Reset)
    # ------------------------------------------------------------------
    def action_show_profile(self) -> None:
        self.refresh_style()
        s = self.style
        p = self.profile

        lines: List[str] = []
        if self.store.last_warning:
            lines.extend(s.rows_wrapped(self.store.last_warning, color_fn=s.yellow, prefix=s.yellow("! ")))
            lines.append(s.divider())

        lines.extend(s.kv_rows("Nama Tampilan", p.get("display_name", "Pengguna"), value_color_fn=s.cyan))
        lines.extend(s.kv_rows("Label Akun", p.get("account_label", "Pribadi")))
        lines.extend(
            s.kv_rows(
                "Paket Favorit",
                plan_display_name(p.get("favorite_plan", "")),
                value_color_fn=s.green if p.get("favorite_plan") else s.dim,
            )
        )
        lines.extend(s.kv_rows("Warna Terminal", p.get("color_preference", "auto")))
        lines.extend(
            s.kv_rows(
                "Terakhir Dibuka",
                f"{plan_display_name(p.get('last_opened_plan', ''))} | {format_timestamp(p.get('last_opened_at', ''))}",
            )
        )
        lines.extend(s.kv_rows("Lokasi File", str(self.store.path), value_color_fn=s.dim))

        history = p.get("history", [])
        lines.append(s.divider())
        lines.append(s.row(s.cyan("Riwayat Buka Halaman Resmi (Terbaru)", bold=True)))
        if not history:
            lines.extend(s.rows_wrapped("Belum ada riwayat pembukaan halaman resmi.", color_fn=s.dim))
        else:
            for item in history[:5]:
                p_obj = PLAN_MAP.get(item.get("plan", ""))
                p_name = p_obj.name if p_obj else item.get("plan", "-")
                ts = format_timestamp(item.get("opened_at", ""))
                lines.extend(
                    s.rows_wrapped(
                        f"{ts} | {p_name}",
                        prefix=f"  {s.dim(s.bullet)} ",
                        subsequent_prefix="    ",
                    )
                )

        lines.append(s.divider())
        lines.extend(
            s.rows_wrapped(
                "Keamanan: Profil lokal hanya menyimpan preferensi teks dan riwayat lokal, tanpa password atau token.",
                color_fn=s.dim,
            )
        )

        s.print_box("Profil Lokal Pengguna", lines)

    def _prompt(self, label: str) -> str:
        """Baca input pengguna dengan format prompt rapi."""
        return input(f"{self.style.cyan('>')} {label}: ").strip()

    def action_edit_profile(self) -> None:
        self.refresh_style()
        s = self.style
        p = self.profile

        intro = [
            *s.rows_wrapped("Tekan Enter untuk mempertahankan nilai yang sudah ada."),
            *s.rows_wrapped(
                "Jangan masukkan password, token, atau data sensitif pada kolom profil.",
                color_fn=s.yellow,
            ),
        ]
        s.print_box("Ubah Profil Lokal", intro)

        cur_name = p.get("display_name", "Pengguna")
        new_name = self._prompt(f"Nama tampilan [{cur_name}]")
        if new_name:
            p["display_name"] = new_name[:50]

        cur_label = p.get("account_label", "Pribadi")
        new_label = self._prompt(f"Label akun (mis. Pribadi/Kerja) [{cur_label}]")
        if new_label:
            p["account_label"] = new_label[:30]

        cur_fav = p.get("favorite_plan", "") or "kosong"
        while True:
            raw_fav = self._prompt(f"Paket target/favorit (plus/pro/ultra/kosong) [{cur_fav}]").lower()
            if raw_fav == "":
                break
            if raw_fav in ("kosong", "none", "-"):
                p["favorite_plan"] = ""
                break
            if raw_fav in PLAN_MAP:
                p["favorite_plan"] = raw_fav
                break
            print(s.red("Pilihan tidak valid. Isi plus, pro, ultra, atau kosong."))

        cur_color = p.get("color_preference", "auto")
        while True:
            raw_color = self._prompt(f"Preferensi warna terminal (auto/always/never) [{cur_color}]").lower()
            if raw_color == "":
                break
            if raw_color in ("auto", "always", "never"):
                p["color_preference"] = raw_color
                break
            print(s.red("Pilihan tidak valid. Isi auto, always, atau never."))

        ok, msg = self.store.save(p)
        self.refresh_style()
        s = self.style
        if ok:
            s.print_box("Profil Diperbarui", s.rows_wrapped(msg, color_fn=s.green))
        else:
            s.print_box("Gagal Menyimpan Profil", s.rows_wrapped(msg, color_fn=s.red))

    def action_reset_profile(self) -> None:
        self.refresh_style()
        s = self.style
        confirm = self._prompt("Yakin ingin mereset seluruh profil & riwayat lokal? (y/N)").lower()
        if confirm != "y":
            s.print_box("Reset Dibatalkan", s.rows_wrapped("Profil lokal tidak diubah.", color_fn=s.yellow))
            return

        self.profile, ok, msg = self.store.reset()
        self.refresh_style()
        s = self.style
        if ok:
            s.print_box("Profil Direset", s.rows_wrapped("Profil dikembalikan ke pengaturan awal.", color_fn=s.green))
        else:
            s.print_box("Gagal Mereset Profil", s.rows_wrapped(msg, color_fn=s.red))

    def submenu_profile(self) -> None:
        while True:
            self.refresh_style()
            s = self.style
            lines = [
                s.row(f"{s.cyan('1.')} Lihat Profil & Riwayat"),
                s.row(f"{s.cyan('2.')} Ubah Profil"),
                s.row(f"{s.red('3.')} Reset Profil"),
                s.divider(),
                s.row(f"{s.dim('0.')} Kembali ke Menu Utama"),
            ]
            print()
            s.print_box("Submenu Profil Lokal", lines)
            choice = self._prompt("Pilih menu profil [0-3]")
            print()
            if choice == "1":
                self.action_show_profile()
            elif choice == "2":
                self.action_edit_profile()
            elif choice == "3":
                self.action_reset_profile()
            elif choice == "0":
                return
            else:
                print(s.red("Pilihan tidak valid. Masukkan angka 0 sampai 3."))

    # ------------------------------------------------------------------
    # Menu Interaktif Utama
    # ------------------------------------------------------------------
    def _print_main_header(self) -> None:
        self.refresh_style()
        s = self.style
        p = self.profile

        fav_label = plan_display_name(p.get("favorite_plan", ""))
        last_plan = p.get("last_opened_plan", "")
        last_at = format_timestamp(p.get("last_opened_at", ""))
        last_info = f"{PLAN_MAP[last_plan].name} ({last_at})" if last_plan in PLAN_MAP else "Belum pernah dibuka"

        lines: List[str] = []
        lines.extend(
            s.rows_wrapped(
                "Asisten lokal yang aman untuk melihat paket resmi Google AI dan membuka halaman langganan resmi.",
                color_fn=s.dim,
            )
        )
        lines.append(s.divider())
        lines.extend(
            s.kv_rows(
                "Profil Aktif",
                f"{p.get('display_name', 'Pengguna')} [{p.get('account_label', 'Pribadi')}]",
                label_width=15,
                value_color_fn=s.cyan,
            )
        )
        lines.extend(
            s.kv_rows(
                "Paket Target",
                fav_label,
                label_width=15,
                value_color_fn=s.green if p.get("favorite_plan") else s.dim,
            )
        )
        lines.extend(s.kv_rows("Terakhir Buka", last_info, label_width=15, value_color_fn=s.dim))
        if self.store.last_warning:
            lines.append(s.divider())
            lines.extend(s.rows_wrapped(self.store.last_warning, color_fn=s.yellow, prefix=s.yellow("! ")))
        lines.append(s.divider())
        lines.append(s.row(f"{s.cyan('1.')} Periksa Lingkungan & Koneksi"))
        lines.append(s.row(f"{s.cyan('2.')} Lihat Daftar Paket Resmi Google AI"))
        lines.append(s.row(f"{s.cyan('3.')} Buka Halaman Langganan Resmi"))
        lines.append(s.row(f"{s.cyan('4.')} Profil Lokal (Lihat / Ubah / Reset)"))
        lines.append(s.row(f"{s.red('0.')} Keluar"))

        s.print_box(f"{APP_NAME} v{APP_VERSION}", lines)

    def _submenu_open_plan(self) -> None:
        self.refresh_style()
        s = self.style
        lines = [
            s.row(f"{s.cyan('1.')} Google AI Plus  {s.green('(Rp75.000/bulan)')}"),
            s.row(f"{s.cyan('2.')} Google AI Pro   {s.green('(Rp309.000/bulan)')}"),
            s.row(f"{s.cyan('3.')} Google AI Ultra {s.green('(Mulai Rp1.579.000/bulan)')}"),
            s.divider(),
            s.row(f"{s.dim('0.')} Kembali"),
        ]
        s.print_box("Pilih Paket untuk Membuka Halaman Resmi", lines)
        choice = self._prompt("Pilih paket [0-3]")
        print()
        mapping = {"1": "plus", "2": "pro", "3": "ultra"}
        if choice in mapping:
            self.action_open_plan(mapping[choice])
        elif choice != "0":
            print(s.red("Pilihan tidak valid. Masukkan angka 0 sampai 3."))

    def run_interactive(self) -> None:
        while True:
            print()
            self._print_main_header()
            choice = self._prompt("Pilih menu [0-4]")
            print()
            if choice == "1":
                self.action_check_environment()
            elif choice == "2":
                self.action_list_plans()
            elif choice == "3":
                self._submenu_open_plan()
            elif choice == "4":
                self.submenu_profile()
            elif choice == "0":
                print(self.style.red("Keluar dari Google AI Plans Helper. Sampai jumpa."))
                return
            else:
                print(self.style.red("Pilihan tidak valid. Masukkan angka 0 sampai 4."))


def build_parser() -> argparse.ArgumentParser:
    parser = argparse.ArgumentParser(
        prog="google_ai_plans_helper.py",
        description=(
            "Google AI Plans Helper: alat CLI lokal untuk memeriksa lingkungan, "
            "melihat paket resmi Google AI, membuka halaman langganan resmi, "
            "dan menyimpan preferensi profil lokal tanpa kredensial."
        ),
    )
    parser.add_argument(
        "--check",
        action="store_true",
        help="Periksa versi Python, sistem operasi, browser default, dan koneksi HTTP ke halaman resmi Google AI.",
    )
    parser.add_argument(
        "--list",
        action="store_true",
        help="Tampilkan daftar paket resmi Google AI (Plus, Pro, Ultra).",
    )
    parser.add_argument(
        "--open",
        choices=("plus", "pro", "ultra"),
        metavar="{plus,pro,ultra}",
        help="Buka halaman langganan resmi Google AI untuk paket pilihan di browser default.",
    )
    parser.add_argument(
        "--profile",
        action="store_true",
        help="Tampilkan ringkasan profil lokal dan riwayat terakhir.",
    )
    parser.add_argument(
        "--no-color",
        action="store_true",
        help="Nonaktifkan warna ANSI pada output terminal.",
    )
    parser.add_argument(
        "--debug",
        action="store_true",
        help="Tampilkan detail diagnostik tambahan.",
    )
    return parser


def main(argv: Optional[Sequence[str]] = None) -> int:
    parser = build_parser()
    args = parser.parse_args(argv)

    app = GoogleAIPlansHelper(cli_no_color=args.no_color, debug=args.debug)
    has_direct_action = any([args.check, args.list, args.open, args.profile])

    try:
        if has_direct_action:
            actions_run = 0
            if args.check:
                app.action_check_environment()
                actions_run += 1
            if args.list:
                if actions_run:
                    print()
                app.action_list_plans()
                actions_run += 1
            if args.profile:
                if actions_run:
                    print()
                app.action_show_profile()
                actions_run += 1
            if args.open:
                if actions_run:
                    print()
                app.action_open_plan(args.open)
            return 0

        app.run_interactive()
        return 0
    except KeyboardInterrupt:
        print()
        print(app.style.red("Dibatalkan oleh pengguna (Ctrl+C). Keluar dengan aman."))
        return 130
    except EOFError:
        print()
        print(app.style.yellow("Input ditutup (EOF). Keluar dengan aman."))
        return 0


if __name__ == "__main__":
    sys.exit(main())

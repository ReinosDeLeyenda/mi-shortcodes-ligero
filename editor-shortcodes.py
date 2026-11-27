import os
import sys
import re
import webview

class EditorApi:
    def parse_shortcodes(self, text):
        new_rows = []
        row_matches = re.findall(r'\[su_row[^\]]*\](.*?)\[/su_row\]', text, flags=re.DOTALL | re.IGNORECASE)
        if not row_matches:
            row_matches = [text]
        for r_body in row_matches:
            col_matches = re.findall(r'\[su_column([^\]]*)\](.*?)\[/su_column\]', r_body, flags=re.DOTALL | re.IGNORECASE)
            if not col_matches:
                col_matches = [(' size="1/1"', r_body)]
            row_cells = []
            for attrs, c_body in col_matches:
                c_body = c_body.strip()
                m_size = re.search(r'size=["\']([^"\']+)["\']', attrs)
                size = m_size.group(1) if m_size else f"1/{len(col_matches)}"
                lines = [l.strip() for l in c_body.splitlines() if l.strip()]
                auto_title = next(iter(lines), "Bloque")
                auto_body = "\n".join(lines[slice(1, None)]).strip() if len(lines) > 1 else ""
                auto_body = re.sub(r'(?m)^([A-Za-zÀ-ÿ0-9\'\-\(\)\s]+?)\s+(\d{1,2})$', r'\1 (\2)', auto_body)
                t_low = auto_title.lower()
                auto_color = "#1b4f8c"
                if "horda" in t_low: auto_color = "#8c1b1b"
                elif "neutral" in t_low: auto_color = "#2e6b4e"
                elif "instancia" in t_low: auto_color = "#245d7a"
                elif "raid" in t_low or "otras" in t_low or "terrallende" in t_low: auto_color = "#4a3b78"
                cell = {"size": size, "type": "box", "title": auto_title, "url": "https://", "color": auto_color, "content": auto_body}
                if m := re.search(r'\[su_box([^\]]*)\](.*?)\[/su_box\]', c_body, flags=re.DOTALL | re.IGNORECASE):
                    cell["type"] = "box"
                    t_m = re.search(r'title=["\']([^"\']*)["\']', m.group(1))
                    c_m = re.search(r'box_color=["\']([^"\']*)["\']', m.group(1))
                    cell["title"] = t_m.group(1) if t_m else "Caja"
                    cell["color"] = c_m.group(1) if c_m else "#1b4f8c"
                    cell["content"] = m.group(2).strip()
                row_cells.append(cell)
            if row_cells:
                new_rows.append(row_cells)
        return new_rows

if __name__ == '__main__':
    api = EditorApi()
    base_path = getattr(sys, '_MEIPASS', os.path.dirname(os.path.abspath(__file__)))
    html_path = os.path.join(base_path, 'editor-ui.html')
    webview.create_window('Editor Visual WebView - Mi Shortcodes Ligero', url=html_path, js_api=api, width=1220, height=780)
    webview.start()
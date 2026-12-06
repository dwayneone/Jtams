"""End-to-end smoke test. Usage: python3 tests/smoke.py http://127.0.0.1:8099"""
import re, sys, urllib.request, urllib.parse, http.cookiejar

BASE = sys.argv[1].rstrip('/')
fails = []


class Client:
    def __init__(self):
        self.cj = http.cookiejar.CookieJar()
        self.op = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(self.cj))

    def req(self, page, params=None, data=None, raw=None):
        q = {'page': page, **(params or {})}
        url = f"{BASE}/index.php?{urllib.parse.urlencode(q)}"
        body = None
        if data is not None:
            data = dict(data)
            data.setdefault('csrf', self.csrf())
            body = urllib.parse.urlencode(data).encode()
        try:
            r = self.op.open(urllib.request.Request(url, body))
            html = r.read().decode()
            return r.status, html, r.geturl()
        except urllib.error.HTTPError as e:
            return e.code, e.read().decode(), url

    def upload(self, page, fields, fname, content, ctype):
        """POST multipart/form-data with one file field named 'attachment'."""
        fields = dict(fields); fields.setdefault('csrf', self.csrf())
        b = '----jtamsboundary'
        parts = []
        for k, v in fields.items():
            parts.append(f'--{b}\r\nContent-Disposition: form-data; name="{k}"\r\n\r\n{v}\r\n'.encode())
        parts.append(f'--{b}\r\nContent-Disposition: form-data; name="attachment"; filename="{fname}"\r\nContent-Type: {ctype}\r\n\r\n'.encode() + content + b'\r\n')
        parts.append(f'--{b}--\r\n'.encode())
        req = urllib.request.Request(f"{BASE}/index.php?page={page}", b''.join(parts), {'Content-Type': f'multipart/form-data; boundary={b}'})
        try:
            r = self.op.open(req); return r.status, r.read().decode(errors='replace'), r.geturl()
        except urllib.error.HTTPError as e:
            return e.code, e.read().decode(errors='replace'), req.full_url

    def raw(self, page, params=None):
        q = {'page': page, **(params or {})}
        try:
            r = self.op.open(f"{BASE}/index.php?{urllib.parse.urlencode(q)}"); return r.status, r.read(), dict(r.headers)
        except urllib.error.HTTPError as e:
            return e.code, e.read(), dict(e.headers)

    def csrf(self):
        _, h, _ = self.req('login' if not self.logged else 'account')
        m = re.search(r'name="csrf" value="([^"]+)"', h)
        return m.group(1)

    logged = False

    def login(self, u, p):
        self.logged = False
        s, h, url = self.req('login', data={'username': u, 'password': p})
        self.logged = 'page=login' not in url
        return self.logged


def check(name, cond, extra=''):
    print(('PASS ' if cond else 'FAIL ') + name + (' ' + extra if (extra and not cond) else ''))
    if not cond: fails.append(name)


def page_ok(c, page, params=None, expect=None, code=200):
    s, h, _ = c.req(page, params)
    ok = s == code and 'Fatal error' not in h and 'Warning:' not in h and 'Notice:' not in h and 'Deprecated:' not in h and 'Stack trace' not in h
    if expect: ok = ok and expect in h
    check(f'GET {page} {params or ""} -> {s}', ok, h[:300] if not ok else '')
    return h


# ---------- anonymous ----------
anon = Client()
s, h, url = anon.req('dashboard')
check('anonymous redirected to login', 'page=login' in url)
check('bad login rejected', not anon.login('admin', 'wrong'))

# ---------- admin ----------
a = Client()
check('admin login', a.login('admin', 'Admin@123'))
for p in ['dashboard', 'employees', 'leave', 'leave_approvals', 'hr_setup', 'trucks', 'drivers', 'dispatch', 'rosters',
          'companies', 'locations', 'requests', 'jobs', 'payments', 'rates', 'reports', 'users', 'account']:
    page_ok(a, p)
for p, prm in [('employees', {'new': 1}), ('employees', {'id': 4}), ('employees', {'edit': 4}), ('trucks', {'new': 1}), ('drivers', {'new': 1}),
               ('dispatch', {'new': 1}), ('dispatch', {'new': 1, 'job': 3, 'date': '2026-12-10'}), ('leave', {'new': 1}), ('jobs', {'id': 3}), ('payments', {'driver_id': 1, 'from': '2026-11-01', 'to': '2026-11-30'}),
               ('payments', {'view': 99}), ('users', {'new': 1}), ('rosters', {'view': 'day'}), ('companies', {'new': 1}), ('locations', {'new': 1})]:
    page_ok(a, p, prm, code=404 if p == 'payments' and prm.get('view') == 99 else 200)

# employee CRUD
s, h, _ = a.req('employees', data={'action': 'save', 'id': 0, 'first_name': 'Test', 'last_name': 'Person', 'email': 'test.person@x.example', 'hire_date': '2026-11-01', 'status': 'Active', 'department_id': 2, 'job_title': 'Clerk'})
check('employee created', 'Test Person' in h and 'EMP-0009' in h, h[:200])
s, h, _ = a.req('employees', data={'action': 'save', 'id': 0, 'first_name': 'Dup', 'last_name': 'X', 'email': 'test.person@x.example', 'hire_date': '2026-11-01', 'status': 'Active'})
check('duplicate email rejected', 'already used' in h)

# leave: file as admin-managed for emp 6 (casual allowed 5, has 2 pending) -> 4 days exceeds remaining-pending
s, h, _ = a.req('leave', data={'action': 'submit', 'employee_id': 4, 'leave_type_id': 3, 'start_date': '2026-12-14', 'end_date': '2026-12-18', 'reason': 't'})
check('leave 5 days casual ok', 'submitted' in h, h[-600:])
s, h, _ = a.req('leave', data={'action': 'submit', 'employee_id': 4, 'leave_type_id': 3, 'start_date': '2026-12-16', 'end_date': '2026-12-17'})
check('overlapping leave rejected', 'overlaps' in h)
s, h, _ = a.req('leave', data={'action': 'submit', 'employee_id': 4, 'leave_type_id': 3, 'start_date': '2026-12-21', 'end_date': '2026-12-22'})
check('over-balance leave rejected', 'Insufficient' in h)

# ---------- hr: approve ----------
hr = Client(); check('hr login', hr.login('hr', 'Hr@123456'))
page_ok(hr, 'leave_approvals', expect='Pending requests')
page_ok(hr, 'trucks', code=403)
page_ok(hr, 'users', code=403)
s, h, _ = hr.req('leave_approvals')
ids = re.findall(r'name="id" value="(\d+)"', h)
check('pending leave listed', len(ids) >= 2)
s, h, _ = hr.req('leave_approvals', data={'action': 'approve', 'id': ids[0], 'note': 'ok'})
check('leave approved', 'Approved' in h or 'approved' in h.lower())
# re-approve same must fail
s, h, _ = hr.req('leave_approvals', data={'action': 'approve', 'id': ids[0]})
check('double decision blocked', 'no longer pending' in h)
page_ok(hr, 'reports', {'type': 'leave', 'from': '2026-01-01', 'to': '2026-12-31', 'go': 1}, expect='Leave utilization')
page_ok(hr, 'reports', {'type': 'payments'}, code=403)

# ---------- company ----------
co = Client(); check('company login', co.login('company', 'Company@123'))
page_ok(co, 'requests'); page_ok(co, 'jobs'); page_ok(co, 'companies'); page_ok(co, 'locations')
page_ok(co, 'employees', code=403); page_ok(co, 'payments', code=403); page_ok(co, 'dispatch', code=403)
page_ok(co, 'jobs', {'id': 3}, code=404)  # job 3 belongs to company 2
s, h, _ = co.req('requests', data={'action': 'submit', 'pickup_location_id': 4, 'dest_location_id': 6, 'cargo_description': 'x', 'weight_tons': 5, 'distance_km': 20, 'requested_date': '2026-12-20'})
check('company cannot use other company location', 'valid pickup' in h)
s, h, _ = co.req('requests', data={'action': 'submit', 'pickup_location_id': 4, 'dest_location_id': 5, 'cargo_description': 'Cement', 'weight_tons': 9, 'distance_km': 110, 'requested_date': '2026-12-20'})
check('company submits request', 'submitted' in h)
s, h, _ = co.req('requests', data={'action': 'submit', 'pickup_location_id': 4, 'dest_location_id': 5, 'cargo_description': 'Heavy', 'weight_tons': 99, 'distance_km': 1, 'requested_date': '2026-12-20'})
check('overweight request rejected', 'exceeds' in h)
s, h, _ = co.req('requests', data={'action': 'approve', 'id': 4})
check('company cannot approve (403)', s == 403)

# register new company
r = Client()
s, h, _ = r.req('register', data={'company': 'Acme Haulage', 'contact': 'Z', 'email': 'a@acme.example', 'phone': '1', 'address': 'x', 'full_name': 'Zed', 'username': 'acme', 'password': 'Passw0rdx', 'password2': 'Passw0rdx'})
check('company self-registration', 'now sign in' in h)
check('new company login', r.login('acme', 'Passw0rdx'))

# ---------- dispatcher: approve -> assign -> start -> complete -> pay ----------
d = Client(); check('dispatcher login', d.login('dispatcher', 'Dispatch@123'))
page_ok(d, 'requests')
s, h, _ = d.req('requests')
check('pending requests visible to dispatcher', 'Approve' in h)
s, h, _ = d.req('requests', data={'action': 'approve', 'id': 4, 'distance_km': 35, 'note': 'ok'})
check('request approved -> job', 'dispatch queue' in h)
s, h, _ = d.req('requests', data={'action': 'reject', 'id': 5, 'note': 'no capacity'})
check('request rejected', 'rejected' in h.lower())
# job ids: 3 existing, new = 4
s, h, _ = d.req('dispatch', data={'action': 'assign', 'job_id': 4, 'truck_id': 4, 'driver_id': 1, 'dispatch_date': '2026-12-10'})
check('maintenance truck refused', 'maintenance' in h.lower())
s, h, _ = d.req('dispatch', data={'action': 'assign', 'job_id': 4, 'truck_id': 1, 'driver_id': 4, 'dispatch_date': '2026-12-10'})
check('expired licence refused', 'licence expires' in h)
s, h, _ = d.req('dispatch', data={'action': 'assign', 'job_id': 4, 'truck_id': 1, 'driver_id': 3, 'dispatch_date': '2026-12-02'})
check('double-booked truck refused (job3 uses T1 on 12-02)', 'already assigned' in h)
s, h, _ = d.req('dispatch', data={'action': 'assign', 'job_id': 4, 'truck_id': 3, 'driver_id': 1, 'dispatch_date': '2026-12-10'})
check('assignment created', 'assigned' in h.lower(), h[-400:])
aid = re.findall(r'name="id" value="(\d+)"', h)
s, h, _ = d.req('dispatch', params={'from': '2026-12-01', 'to': '2026-12-31'})
aid = max(int(x) for x in re.findall(r'name="id" value="(\d+)"', h))
s, h, _ = d.req('dispatch', data={'action': 'complete', 'id': aid})
check('cannot complete before start', 'not valid' in h)
s, h, _ = d.req('dispatch', data={'action': 'start', 'id': aid})
check('dispatch started', 'started' in h)
s, h, _ = d.req('trucks')
check('truck shows On Dispatch', 'On Dispatch' in h)
s, h, _ = d.req('dispatch', data={'action': 'complete', 'id': aid})
check('dispatch completed -> trip', 'trip recorded' in h)
s, h, _ = d.req('trucks')
check('truck available again', 'On Dispatch' not in h)

# roster
s, h, _ = d.req('rosters', data={'action': 'generate', 'from': '2026-12-07', 'to': '2026-12-11', 'standby': 1, 'view': 'week', 'start': '2026-12-07', 'day': ''})
check('roster generated', 'Roster generated' in h, h[-300:])
page_ok(d, 'rosters', {'view': 'week', 'start': '2026-12-07'}, expect='Standby')

# jobs
page_ok(d, 'jobs', {'id': 4}, expect='Delivered')

# ---------- admin payroll ----------
s, h, _ = a.req('payments', params={'driver_id': 1, 'from': '2026-11-01', 'to': '2026-12-31'})
# driver 1: trips 18t/110km (Nov) + 14t/35km (Dec) -> 2*5000 + 32*450 + 145*60 = 10000+14400+8700 = 33100
check('payroll calculation', 'J$33,100.00' in h, re.sub(r'<[^>]+>', ' ', h)[-900:])
s, h, _ = a.req('payments', data={'action': 'generate', 'driver_id': 1, 'from': '2026-11-01', 'to': '2026-12-31'})
check('payment generated', 'J$33,100.00' in h)
s, h, _ = a.req('payments', data={'action': 'generate', 'driver_id': 1, 'from': '2026-11-01', 'to': '2026-12-31'})
check('no double payment of same trips', 'No unpaid trips' in h)
s, h, _ = a.req('payments', data={'action': 'paid', 'id': 1})
check('marked paid', 'Paid' in h)
page_ok(a, 'dashboard', expect='Driver payments per month')

# users
s, h, _ = a.req('users', data={'action': 'save', 'id': 0, 'username': 'newhr', 'full_name': 'New HR', 'role': 'hr', 'password': 'Longpass1', 'active': 1})
check('user created', 'User saved' in h)
nh = Client(); check('new user can login', nh.login('newhr', 'Longpass1'))
s, h, _ = a.req('users', data={'action': 'save', 'id': 1, 'username': 'admin', 'full_name': 'x', 'role': 'hr', 'active': 1})
check('cannot demote self', 'cannot disable or demote' in h)
# reports + csv
page_ok(a, 'reports', {'type': 'performance', 'from': '2026-01-01', 'to': '2026-12-31', 'go': 1}, expect='Tyrone')
s, h, _ = a.req('reports', {'type': 'dispatch', 'from': '2026-01-01', 'to': '2026-12-31', 'export': 'csv'})
check('csv export', h.startswith('Date,Job,Company'), h[:80])
# csrf
s, h, _ = a.req('employees', data={'action': 'delete', 'id': 8, 'csrf': 'bad'})
check('bad csrf rejected', s == 400)
# FK-protected delete
s, h, _ = a.req('trucks', data={'action': 'delete', 'id': 1})
check('delete of used truck handled', 'cannot be deleted' in h)
page_ok(a, 'nonexistent', code=404)

# ================= rubric additions =================
import os
MAIL_LOG = os.environ.get('MAIL_LOG', 'storage/logs/mail.log')
mail = open(MAIL_LOG).read() if os.path.exists(MAIL_LOG) else ''
check('welcome email sent on registration', 'To: Zed <a@acme.example>' in mail and 'Welcome to JTAMS' in mail, mail[-300:])
check('decision email sent on approve', 'Service request #4 Approved' in mail)
check('decision email sent on reject', 'Service request #5 Rejected' in mail)

# validation keeps submitted values and shows specific errors (422)
s, h, _ = co.req('requests', data={'action': 'submit', 'pickup_location_id': 4, 'dest_location_id': 4, 'cargo_description': 'Keep-this-cargo-text', 'weight_tons': 3, 'distance_km': 9, 'requested_date': '2026-12-20'})
check('invalid request -> 422', s == 422, str(s))
check('form keeps submitted values', 'value="Keep-this-cargo-text"' in h and 'must be different' in h)
s, h, _ = a.req('employees', data={'action': 'save', 'id': 0, 'first_name': 'Kept', 'last_name': 'Value', 'email': 'not-an-email', 'hire_date': '2026-11-01', 'status': 'Active'})
check('employee form keeps values on error', s == 422 and 'value="Kept"' in h and 'valid email' in h)

# uploads
pdf = b'%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF\n'
base = {'action': 'submit', 'pickup_location_id': 4, 'dest_location_id': 5, 'cargo_description': 'With waybill', 'weight_tons': 4, 'distance_km': 100, 'requested_date': '2026-12-21'}
s, h, _ = co.upload('requests', base, 'waybill.pdf', pdf, 'application/pdf')
check('valid PDF upload accepted', 'submitted' in h and 'waybill.pdf' in h, h[-500:])
s, h, _ = co.upload('requests', dict(base, cargo_description='Evil'), 'shell.png', b'<?php echo "pwned"; ?>', 'image/png')
check('fake PNG (PHP code) rejected by MIME check', s == 422 and 'must be a PDF, JPG or PNG' in h)
s, h, _ = co.upload('requests', dict(base, cargo_description='Huge'), 'big.pdf', b'%PDF-1.4\n' + b'0' * (2 * 1024 * 1024 + 10), 'application/pdf')
check('oversized upload rejected', s == 422 and 'too large' in h, h[-300:])
s, h, _ = co.req('requests')
fid = re.search(r'page=requests&(?:amp;)?file=(\d+)', h)
check('attachment link shown to owner', bool(fid))
if fid:
    st, body, hd = co.raw('requests', {'file': fid.group(1)})
    check('owner can download attachment', st == 200 and body.startswith(b'%PDF') and 'attachment' in hd.get('Content-Disposition', ''))
    st, body, hd = d.raw('requests', {'file': fid.group(1)})
    check('staff can download attachment', st == 200 and body.startswith(b'%PDF'))
    st, body, hd = r.raw('requests', {'file': fid.group(1)})
    check('other company cannot download attachment (404)', st == 404)
stored = os.listdir('storage/uploads/requests') if os.path.isdir('storage/uploads/requests') else []
check('stored under random server name', any(re.fullmatch(r'[a-f0-9]{32}\.pdf', f) for f in stored) and not any(f.endswith('.php') or 'shell' in f for f in stored))

# ownership: direct request manipulation
s, h, _ = r.req('requests', data={'action': 'cancel', 'id': 4})  # acme cancelling CCD's request
check('other company cannot cancel request', 'Only pending requests' in h)
s, h, _ = r.req('locations', data={'action': 'delete', 'id': 4})  # CCD's location
check('other company cannot delete location (403)', s == 403)
s, h, _ = r.req('locations', params={'edit': 4})
check('other company cannot open location edit (403)', s == 403)
s, h, _ = r.req('companies', data={'action': 'save', 'id': 1, 'name': 'Hijacked', 'email': 'x@x.example'})
s, h, _ = a.req('companies')
check('company save ignores posted id (only own company renamed)', 'Caribbean Cement Distributors' in h and 'Island Fresh Produce Ltd' in h and 'Acme Haulage' not in h and 'Hijacked' in h)
s, h, _ = co.req('companies', data={'action': 'delete', 'id': 2})
check('company user cannot delete companies (403)', s == 403)
s, h, _ = co.req('jobs', data={'action': 'cancel', 'id': 4})
check('company user cannot cancel jobs (403)', s == 403)
s, h, _ = d.req('users')
check('dispatcher cannot open users (403)', s == 403)

# reports: run is POST (logged), CSV is GET
s, h, _ = a.req('reports', data={'type': 'performance', 'from': '2026-01-01', 'to': '2026-12-31'})
check('report run via POST logs history', 'Recently generated' in h and 'Driver / employee performance</td>' in h)
s, h, _ = a.req('reports', {'type': 'performance', 'from': '2026-12-31', 'to': '2026-01-01'})
check('report rejects reversed dates', 'must be on or after' in h)
s, h, _ = d.req('reports', {'type': 'payments'})
check('dispatcher blocked from payment report (403)', s == 403)

# logout: GET does nothing, POST without token rejected, POST with token ends session
s, h, url = nh.req('logout')
check('GET logout does not log out', 'page=dashboard' in url)
s, h, _ = nh.req('logout', data={'csrf': 'bad'})
check('logout without valid CSRF rejected (400)', s == 400)
s, h, url = nh.req('logout', data={})
check('POST logout ends session', 'page=login' in url)
s, h, url = nh.req('dashboard')
check('after logout protected page redirects to login', 'page=login' in url)

# safe errors: no stack traces or SQL in responses
s, h, _ = a.req('employees', {'id': "1' OR '1'='1"})
check('SQL-ish id handled safely', 'SQLSTATE' not in h and 'Stack trace' not in h)
print('\nFAILED:', fails if fails else 'none')
sys.exit(1 if fails else 0)

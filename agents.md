# Agent Guidelines - Suntoyo Project

## Core Principle
Setiap task HARUS mengikuti PRD dan menggunakan skill yang tersedia sebelum memulai pekerjaan.

## Workflow Mandatory

### 1. Sebelum Memulai Task Apapun
```
1. Baca PRD (prd-suntoyo.md) untuk memahami requirements
2. Identifikasi skill yang relevan dari daftar available skills
3. Load skill dengan tool `skill` sebelum eksekusi
4. Ikuti instruksi dari skill yang sudah di-load
```

### 2. Skill Usage Matrix

#### Planning & Design Tasks
- **brainstorming** → WAJIB sebelum fitur baru atau modifikasi behavior
- **writing-plans** → Setelah brainstorming, sebelum coding
- **design-system** → Untuk token architecture dan component specs
- **ui-ux-pro-max** → Untuk semua UI/UX work

#### Development Tasks
- **test-driven-development** → Sebelum implementasi fitur atau bugfix
- **executing-plans** → Saat execute plan di session saat ini
- **subagent-driven-development** → Untuk independent tasks dengan subagent
- **using-git-worktrees** → Saat mulai feature work yang perlu isolation

#### Quality & Integration
- **systematic-debugging** → Sebelum propose fixes untuk bugs
- **verification-before-completion** → Sebelum claim work complete
- **requesting-code-review** → Sebelum merge
- **receiving-code-review** → Saat terima feedback
- **finishing-a-development-branch** → Saat implementasi complete

#### Specialized Tasks
- **security-audit** → Untuk security questions/reviews
- **ui-styling** → Untuk shadcn/ui, Tailwind, accessible components
- **banner-design** → Untuk banner/social media assets
- **slides** → Untuk presentasi HTML dengan Chart.js

## Enforcement Rules

### Rule 1: No Skill = No Start
Tidak boleh mulai task apapun tanpa load skill yang relevan terlebih dahulu.

### Rule 2: PRD is Gospel
Semua keputusan harus align dengan PRD. Jika ada conflict, konfirmasi dengan user.

### Rule 3: Lazy Senior Developer
- Stdlib first
- Native platform features over libraries
- Shortest diff wins
- No unrequested abstractions
- Delete > add
- Boring > clever

### Rule 4: Verification is Mandatory
Sebelum claim "done":
1. Run build/compile
2. Run tests
3. Verify output
4. Load `verification-before-completion` skill

### Rule 5: Security by Default
- Input validation at trust boundaries
- Error handling untuk prevent data loss
- Secure coding patterns (parameterized queries, etc.)
- Never skip security checks

## Task Flow Examples

### Example 1: New Feature
```
User: "Tambah fitur user authentication"

Agent Actions:
1. skill("brainstorming") → explore options
2. Read prd-suntoyo.md → check requirements
3. skill("writing-plans") → create implementation plan
4. skill("test-driven-development") → write tests first
5. skill("executing-plans") → implement
6. skill("verification-before-completion") → verify
7. skill("requesting-code-review") → before merge
```

### Example 2: Bug Fix
```
User: "Fix login error"

Agent Actions:
1. skill("systematic-debugging") → diagnose root cause
2. Read prd-suntoyo.md → check expected behavior
3. skill("test-driven-development") → write failing test
4. Implement fix
5. skill("verification-before-completion") → confirm fix
```

### Example 3: UI Component
```
User: "Buat dashboard component"

Agent Actions:
1. skill("brainstorming") → design options
2. Read prd-suntoyo.md → check design requirements
3. skill("ui-ux-pro-max") → UI/UX best practices
4. skill("ui-styling") → shadcn/ui + Tailwind
5. skill("test-driven-development") → component tests
6. Implement
7. skill("verification-before-completion") → verify rendering
```

## PRD Reference Points

Setiap task harus reference:
1. **Functional Requirements** dari PRD
2. **Non-Functional Requirements** (performance, security, etc.)
3. **Tech Stack** yang sudah defined
4. **Design Guidelines** jika ada
5. **Business Rules** yang applicable

## Skill Loading Command

```
skill("skill-id")
```

Skills akan return instructions yang harus diikuti sebelum proceed.

## Context Preservation

- PRD location: `./prd-suntoyo.md`
- Agents guideline: `./agents.md` (this file)
- Always check both files before starting work

## Anti-Patterns (FORBIDDEN)

❌ Start coding tanpa brainstorming untuk fitur baru
❌ Skip test writing
❌ Claim "done" tanpa verification
❌ Add dependencies tanpa check stdlib/native alternatives
❌ Implement tanpa read PRD
❌ Create abstractions yang tidak diminta
❌ Skip security validation
❌ Merge tanpa code review

## Success Criteria

✅ Skill loaded sebelum task start
✅ PRD consulted dan followed
✅ Tests written dan passing
✅ Verification run dan confirmed
✅ Shortest working diff
✅ Security checks passed
✅ No unnecessary abstractions

---

**Remember**: The best code is the code never written. Always question if something needs to exist before writing it.
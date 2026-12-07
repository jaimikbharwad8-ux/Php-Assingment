# AI Log
> Fill with YOUR real interactions (5–10). Graders check at least 2 genuine AI mistakes. Candidates to look for and verify yourself:
1. **Prompt:** "Build upload endpoint" → check whether the AI trusted `$_FILES['type']`/file extension (client-controlled). Fix: `finfo` + `getimagesize` + re-encode.
2. **Prompt:** "Identify returning visitors" → check whether it used name only (collisions/privacy leak). Fix: hashed cookie token.
3. **Prompt:** "Handle simultaneous uploads" → check for user-supplied/timestamp filenames (collisions). Fix: `random_bytes` names.
4. **Prompt:** "Slideshow" → check that it does not replay old photos on page load or miss photos uploaded together.
For each entry record: prompt, AI output, what was wrong, how you noticed, how you fixed it.

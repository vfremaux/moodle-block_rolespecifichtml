2025042900 (X.X.0001) : Coding style: the PSR12 operator spacing rules are now disabled at the top of the PHP files, as string concatenations are
written without spaces. No functional change.
Coding style: useless MOODLE_INTERNAL checks are removed from the PHP files that only declare a class.

2025042900 (X.X.0002) : Security: the block configuration is now decoded with unserialize_object(), so that no other class than stdClass can be
instantiated from the stored data.
Fix: the embedded files are now stored in the right file area and can be served again. The global search and replace now
processes all the contents of the block.
Fix: each content now has its own files, so that saving a content no longer deletes the images of the others.
The embedded files are now included in the course backups, and restored with their content.

2025042900 (X.X.0003) : Coding style: phpcs and phpmd fixes (docblocks, short arrays, language strings order, unused
variables...). No functional change.

2025042900 (X.X.0004) : Coding style: multi-line calls, class braces, control structures and switch cases now follow the
PSR12 rules. No functional change.

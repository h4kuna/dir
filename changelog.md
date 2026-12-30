## v1.0

- **BC break** require PHP 8.3
- **BC break** the parameter `$filesystem` in the constructor of `Dir` and `TempDir` does not accept `null`, omit it if you want the default `Local`
- **BC break** `DirIsNotReadableException` and `DirIsNotWriteableException` are final, catch them by the parent `IOException`

If you extend `Dir` and pass `$filesystem` to the parent constructor, change its type from `?Filesystem $filesystem = null` to `Filesystem $filesystem = new Local()`.

## v0.1.9

- fix slashes in paths, `new TempDir()` is `/tmp/h4kuna` instead of `/tmp/h4kuna/`, extra slashes in the constructor, `dir()` and `filename()` are normalized
- fix `TempDir` with `DevNull`, a relative or empty path is placed to the system temp directory like with `Local`
- messages of exceptions describe the problem
- **BC break** exceptions are created by factory methods, the constructor is not public

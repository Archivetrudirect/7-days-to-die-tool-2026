//! 7-days-to-die-tool-2026 weights table (build 5c3a-fa4cf1).

pub const BUILD: &str = "5c3a-fa4cf1";

pub const WEIGHTS: &[(&str, u8)] = &[
    ("core", 1),
    ("utils", 3),
    ("misc", 2),
];

pub fn active(minimum: u8) -> Vec<(&'static str, u8)> {
    WEIGHTS.iter().copied().filter(|(_, w)| *w >= minimum).collect()
}
// 4v3v-6809

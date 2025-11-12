<!doctype html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style type="text/tailwindcss">

        /* @custom-variant dark (&:is(.dark *)); */

:root {
  /* Updated to use custom hex colors for village theme */
  --background: #faf8f3;
  --foreground: #1a1a1a;
  --card: #ffffff;
  --card-foreground: #1a1a1a;
  --popover: #ffffff;
  --popover-foreground: #1a1a1a;
  --primary: #2d5016;
  --primary-foreground: #faf8f3;
  --secondary: #f5f1e8;
  --secondary-foreground: #2d5016;
  --muted: #e8e4d9;
  --muted-foreground: #6b6b6b;
  --accent: #4a7c2c;
  --accent-foreground: #faf8f3;
  --destructive: #d32f2f;
  --destructive-foreground: #ffffff;
  --border: #e8e4d9;
  --input: #f5f1e8;
  --ring: #4a7c2c;
  --chart-1: #4a7c2c;
  --chart-2: #6b9d3d;
  --chart-3: #8dbe4f;
  --chart-4: #afd961;
  --chart-5: #d1f073;
  --radius: 0.625rem;
  --sidebar: #faf8f3;
  --sidebar-foreground: #1a1a1a;
  --sidebar-primary: #2d5016;
  --sidebar-primary-foreground: #faf8f3;
  --sidebar-accent: #f5f1e8;
  --sidebar-accent-foreground: #2d5016;
  --sidebar-border: #e8e4d9;
  --sidebar-ring: #4a7c2c;
}

.dark {
  --background: #0f1419;
  --foreground: #f5f1e8;
  --card: #1a1f26;
  --card-foreground: #f5f1e8;
  --popover: #1a1f26;
  --popover-foreground: #f5f1e8;
  --primary: #8dbe4f;
  --primary-foreground: #0f1419;
  --secondary: #2a3038;
  --secondary-foreground: #8dbe4f;
  --muted: #3a4450;
  --muted-foreground: #b0b0b0;
  --accent: #afd961;
  --accent-foreground: #0f1419;
  --destructive: #ff6b6b;
  --destructive-foreground: #0f1419;
  --border: #2a3038;
  --input: #2a3038;
  --ring: #8dbe4f;
  --chart-1: #8dbe4f;
  --chart-2: #afd961;
  --chart-3: #d1f073;
  --chart-4: #6b9d3d;
  --chart-5: #4a7c2c;
  --sidebar: #1a1f26;
  --sidebar-foreground: #f5f1e8;
  --sidebar-primary: #8dbe4f;
  --sidebar-primary-foreground: #0f1419;
  --sidebar-accent: #2a3038;
  --sidebar-accent-foreground: #8dbe4f;
  --sidebar-border: #2a3038;
  --sidebar-ring: #8dbe4f;
}

@theme inline {
  --font-sans: "Poppins", "Geist Fallback";
  --font-mono: "Poppins", "Geist Mono Fallback";
  --color-background: var(--background);
  --color-foreground: var(--foreground);
  --color-card: var(--card);
  --color-card-foreground: var(--card-foreground);
  --color-popover: var(--popover);
  --color-popover-foreground: var(--popover-foreground);
  --color-primary: var(--primary);
  --color-primary-foreground: var(--primary-foreground);
  --color-secondary: var(--secondary);
  --color-secondary-foreground: var(--secondary-foreground);
  --color-muted: var(--muted);
  --color-muted-foreground: var(--muted-foreground);
  --color-accent: var(--accent);
  --color-accent-foreground: var(--accent-foreground);
  --color-destructive: var(--destructive);
  --color-destructive-foreground: var(--destructive-foreground);
  --color-border: var(--border);
  --color-input: var(--input);
  --color-ring: var(--ring);
  --color-chart-1: var(--chart-1);
  --color-chart-2: var(--chart-2);
  --color-chart-3: var(--chart-3);
  --color-chart-4: var(--chart-4);
  --color-chart-5: var(--chart-5);
  --radius-sm: calc(var(--radius) - 4px);
  --radius-md: calc(var(--radius) - 2px);
  --radius-lg: var(--radius);
  --radius-xl: calc(var(--radius) + 4px);
  --color-sidebar: var(--sidebar);
  --color-sidebar-foreground: var(--sidebar-foreground);
  --color-sidebar-primary: var(--sidebar-primary);
  --color-sidebar-primary-foreground: var(--sidebar-primary-foreground);
  --color-sidebar-accent: var(--sidebar-accent);
  --color-sidebar-accent-foreground: var(--sidebar-accent-foreground);
  --color-sidebar-border: var(--sidebar-border);
  --color-sidebar-ring: var(--sidebar-ring);
}

@layer base {
  * {
    @apply border-border outline-ring/50;
  }
  body {
    @apply bg-background text-foreground;
  }
}
    </style>
</head>

<body>
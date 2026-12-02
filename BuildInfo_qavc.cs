using System;
using System.Collections.Generic;
using System.Linq;

namespace gta5onlinebot2026;

public static class BuildInfo
{
public sealed record Score(string Name, int Points);

    public const string Version = "bs27-93b10d";
    private static readonly string[] TOPICS = { "core", "utils", "misc" };

public static IEnumerable<Score> Ranked()
        => TOPICS.Select((t, i) => new Score(t, i * 7 + 3));
}

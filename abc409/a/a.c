#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  char s[104];
  char s2[104];
  int n;

  scanf("%d", &n);
  scanf("%s", s);
  scanf("%s", s2);
  for (int i = 0; i < n; i++) {
	if (s[i] == s2[i] && s[i] == 'o') {
		puts("Yes");
		return 0;
	}
  }
  puts("No");
  return 0;
}
